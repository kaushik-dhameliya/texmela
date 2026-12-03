<?php

namespace App\Http\Controllers;

use App\Models\PaymentTransaction;
use App\Models\PaymentWebhookEvent;
use App\Services\MarketplaceSettings;
use App\Services\PaymentSettlementService;
use Illuminate\Http\Request;
use Razorpay\Api\Api;

class RazorpayWebhookController
{
    public function __invoke(Request $request, MarketplaceSettings $settings, PaymentSettlementService $settlements)
    {
        $payload = $request->getContent();
        $signature = $request->header('X-Razorpay-Signature');
        $gateway = $settings->razorpay();

        abort_unless($gateway['key'] && $gateway['secret'] && $gateway['webhook_secret'], 503, 'Razorpay webhook configuration is incomplete.');
        abort_unless($signature, 401, 'Missing webhook signature.');

        try {
            (new Api($gateway['key'], $gateway['secret']))->utility->verifyWebhookSignature($payload, $signature, $gateway['webhook_secret']);
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json(['ok' => false, 'message' => 'Invalid webhook signature.'], 401);
        }

        $event = $request->input('event');
        $eventId = $request->header('X-Razorpay-Event-Id') ?: hash('sha256', $payload);
        $paymentId = $request->input('payload.payment.entity.id');
        $orderId = $request->input('payload.payment.entity.order_id');
        $payment = PaymentTransaction::where('gateway_order_id', $orderId)->orWhere('gateway_payment_id', $paymentId)->first();
        $history = PaymentWebhookEvent::firstOrCreate(['event_id' => $eventId], [
            'payment_transaction_id' => $payment?->id,
            'event' => $event ?: 'unknown',
            'payload' => $request->all(),
            'signature_verified' => true,
            'processed_at' => now(),
        ]);

        if (! $history->wasRecentlyCreated) {
            return response()->json(['ok' => true, 'duplicate' => true]);
        }
        if (! $payment) {
            return response()->json(['ok' => true]);
        }
        if ($payment->status === 'captured') {
            return response()->json(['ok' => true]);
        }

        $gatewayAmount = (int) $request->input('payload.payment.entity.amount', 0);
        if ($event === 'payment.captured' && $gatewayAmount !== (int) round((float) $payment->amount * 100)) {
            return response()->json(['ok' => false, 'message' => 'Amount mismatch'], 422);
        }
        if ($event === 'payment.captured') {
            $settlements->capture($payment, $paymentId, $request->all());
        } elseif ($event === 'payment.authorized') {
            $payment->update(['gateway_payment_id' => $paymentId, 'status' => 'authorized', 'payload' => $request->all()]);
        } elseif ($event === 'payment.failed') {
            $settlements->fail($payment, $request->all());
        }

        return response()->json(['ok' => true]);
    }
}
