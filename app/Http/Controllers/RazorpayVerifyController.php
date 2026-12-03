<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\PaymentTransaction;
use App\Services\MarketplaceSettings;
use App\Services\PaymentSettlementService;
use Illuminate\Http\Request;
use Razorpay\Api\Api;

class RazorpayVerifyController
{
    public function __invoke(Request $request, MarketplaceSettings $settings, PaymentSettlementService $settlements)
    {
        $data = $request->validate([
            'razorpay_order_id' => 'required',
            'razorpay_payment_id' => 'required',
            'razorpay_signature' => 'required',
        ]);

        $payment = PaymentTransaction::where('gateway_order_id', $data['razorpay_order_id'])
            ->where('user_id', $request->user()->id)
            ->firstOrFail();
        $gateway = $settings->razorpay();
        abort_unless($gateway['key'] && $gateway['secret'], 503, 'Razorpay is not configured.');

        $paymentSettled = false;

        try {
            $api = new Api($gateway['key'], $gateway['secret']);
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id' => $data['razorpay_order_id'],
                'razorpay_payment_id' => $data['razorpay_payment_id'],
                'razorpay_signature' => $data['razorpay_signature'],
            ]);

            $gatewayPayment = $api->payment->fetch($data['razorpay_payment_id']);
            if (
                (string) ($gatewayPayment['order_id'] ?? '') !== (string) $data['razorpay_order_id']
                || (int) ($gatewayPayment['amount'] ?? 0) !== (int) round((float) $payment->amount * 100)
            ) {
                throw new \RuntimeException('Razorpay payment amount or order mismatch.');
            }

            $gatewayStatus = (string) ($gatewayPayment['status'] ?? '');
            if ($gatewayStatus !== 'captured') {
                if ($gatewayStatus === 'authorized') {
                    $payment->update(['gateway_payment_id' => $data['razorpay_payment_id'], 'status' => 'authorized', 'payload' => $data]);
                } else {
                    $settlements->fail($payment, [...$data, 'gateway_status' => $gatewayStatus]);
                }

                return redirect('/dashboard')->withErrors([
                    'payment' => $gatewayStatus === 'authorized'
                        ? 'Payment is authorized and awaiting capture. Wallets will be credited only after capture.'
                        : 'Payment was not captured. No wallet amount was credited.',
                ]);
            }

            $settlements->capture($payment, $data['razorpay_payment_id'], $data);
            $paymentSettled = true;

            try {
                $payment->load('order.items');
                CartItem::where('user_id', $request->user()->id)
                    ->whereIn('design_id', $payment->order?->items->pluck('design_id') ?? [])
                    ->delete();
            } catch (\Throwable $cleanupException) {
                report($cleanupException);
            }
        } catch (\Throwable $exception) {
            if (! $paymentSettled) {
                $settlements->fail($payment, ['event' => 'payment.signature.verification.failed']);
            }
            report($exception);

            return redirect('/dashboard')->withErrors(['payment' => 'Payment verification failed. No wallet amount was credited.']);
        }

        return redirect('/dashboard')->with('success', 'Payment successful. Admin and vendor wallets were credited.');
    }
}
