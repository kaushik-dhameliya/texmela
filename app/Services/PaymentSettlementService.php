<?php

namespace App\Services;

use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\DB;

class PaymentSettlementService
{
    public function __construct(private WalletService $wallets, private MarketplaceSettings $settings) {}

    public function capture(PaymentTransaction $payment, string $paymentId, array $payload = []): void
    {
        DB::transaction(function () use ($payment, $paymentId, $payload) {
            $payment = PaymentTransaction::whereKey($payment->id)->lockForUpdate()->with('order.items.vendor')->firstOrFail();
            if ($payment->status === 'captured') {
                return;
            }
            $payment->update(['gateway_payment_id' => $paymentId, 'status' => 'captured', 'payload' => $payload]);
            $order = $payment->order;
            $order->update(['status' => 'paid', 'razorpay_payment_id' => $paymentId]);
            foreach ($order->items as $item) {
                $reference = 'order-'.$order->id.'-item-'.$item->id;
                if (! $item->vendor->wallet?->transactions()->where('reference', $reference)->exists()) {
                    $this->wallets->credit($item->vendor, (float) $item->vendor_amount, $order->id, $reference, 'Sale earnings after commission.');
                }
                $commission = (float) $item->commission_amount;
                $account = $this->settings->commissionAccount();
                if ($commission > 0 && $account) {
                    $commissionReference = 'commission-order-'.$order->id.'-item-'.$item->id;
                    if (! $account->wallet?->transactions()->where('reference', $commissionReference)->exists()) {
                        $this->wallets->credit($account, $commission, $order->id, $commissionReference, 'Marketplace commission from order sale.');
                    }
                }
            }
        });
    }

    public function cancel(PaymentTransaction $payment, array $payload = []): void
    {
        DB::transaction(function () use ($payment, $payload) {
            $payment = PaymentTransaction::whereKey($payment->id)->lockForUpdate()->with('order')->firstOrFail();

            if (in_array($payment->status, ['captured', 'failed', 'refunded', 'cancelled'], true)) {
                return;
            }

            $payment->update([
                'status' => 'cancelled',
                'payload' => array_merge($payment->payload ?? [], $payload),
            ]);

            if ($payment->order && ! in_array($payment->order->status, ['paid', 'refunded'], true)) {
                $payment->order->update(['status' => 'cancelled']);
            }
        });
    }
    public function fail(PaymentTransaction $payment, array $payload = []): void
    {
        DB::transaction(function () use ($payment, $payload) {
            $payment = PaymentTransaction::whereKey($payment->id)->lockForUpdate()->with('order')->firstOrFail();
            if ($payment->status === 'captured') {
                return;
            } $payment->update(['status' => 'failed', 'payload' => $payload]);
            if ($payment->order && $payment->order->status !== 'paid') {
                $payment->order->update(['status' => 'failed']);
            }
        });
    }
}
