<?php

namespace App\Services;

use App\Mail\PaymentRefundMail;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Razorpay\Api\Api;

class PaymentRefundService
{
    public function __construct(
        private WalletService $wallets,
        private MarketplaceSettings $settings,
    ) {}

    public function refund(PaymentTransaction $payment, string $reason = ''): void
    {
        $refundedPayment = null;
        $didRefund = DB::transaction(function () use ($payment, $reason, &$refundedPayment): bool {
            $lockedPayment = PaymentTransaction::query()
                ->whereKey($payment->id)
                ->lockForUpdate()
                ->with('order.items.vendor', 'order.buyer')
                ->firstOrFail();

            if ($lockedPayment->status === 'refunded') {
                return false;
            }

            if ($lockedPayment->status !== 'captured' || ! $lockedPayment->order || $lockedPayment->order->status !== 'paid') {
                throw ValidationException::withMessages(['refund' => 'Only a captured paid transaction can be refunded.']);
            }

            $gateway = $this->settings->razorpay();
            $hasKey = (bool) $gateway['key'];
            $hasSecret = (bool) $gateway['secret'];
            if ($hasKey !== $hasSecret) {
                throw ValidationException::withMessages(['refund' => 'Razorpay configuration is incomplete.']);
            }
            if ($hasKey && blank($lockedPayment->gateway_payment_id)) {
                throw ValidationException::withMessages(['refund' => 'The captured transaction has no Razorpay payment ID.']);
            }

            $account = $this->settings->commissionAccount();
            $debits = [];
            foreach ($lockedPayment->order->items as $item) {
                $debits[] = [
                    'user' => $item->vendor,
                    'amount' => (float) $item->vendor_amount,
                    'reference' => 'refund-order-'.$lockedPayment->order_id.'-item-'.$item->id,
                    'description' => 'Refund reversal for order '.$lockedPayment->order->order_number.'.',
                ];
                if ((float) $item->commission_amount > 0 && $account) {
                    $debits[] = [
                        'user' => $account,
                        'amount' => (float) $item->commission_amount,
                        'reference' => 'refund-commission-order-'.$lockedPayment->order_id.'-item-'.$item->id,
                        'description' => 'Commission reversal for refunded order '.$lockedPayment->order->order_number.'.',
                    ];
                }
            }

            $requiredByUser = [];
            foreach ($debits as $debit) {
                $requiredByUser[$debit['user']->id] = ($requiredByUser[$debit['user']->id] ?? 0) + $debit['amount'];
            }
            foreach ($requiredByUser as $userId => $amount) {
                $balance = (float) DB::table('wallets')->where('vendor_id', $userId)->lockForUpdate()->value('balance');
                if ($balance < $amount) {
                    throw ValidationException::withMessages(['refund' => 'Refund cannot be reconciled because a wallet balance is already below the amount to reverse.']);
                }
            }

            $refundPayload = ['mode' => $hasKey ? 'razorpay' : 'demo'];
            if ($hasKey) {
                $response = (new Api($gateway['key'], $gateway['secret']))
                    ->payment
                    ->fetch($lockedPayment->gateway_payment_id)
                    ->refund([
                        'amount' => (int) round((float) $lockedPayment->amount * 100),
                        'receipt' => $lockedPayment->order->order_number,
                    ]);
                $refundPayload['gateway'] = $response->toArray();
            }

            foreach ($debits as $debit) {
                $this->wallets->debit($debit['user'], $debit['amount'], $debit['reference'], $debit['description']);
            }

            $payload = (array) $lockedPayment->payload;
            $payload['refund'] = array_merge($refundPayload, [
                'reason' => $reason,
                'processed_at' => now()->toIso8601String(),
            ]);
            $lockedPayment->update(['status' => 'refunded', 'payload' => $payload]);
            $lockedPayment->order->update(['status' => 'refunded']);
            $refundedPayment = $lockedPayment;

            return true;
        });

        if ($didRefund && $refundedPayment?->order?->buyer?->email) {
            Mail::to($refundedPayment->order->buyer->email)->send(new PaymentRefundMail($refundedPayment, $reason));
        }
    }
}
