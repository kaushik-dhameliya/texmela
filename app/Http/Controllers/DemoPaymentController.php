<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MarketplaceSettings;
use App\Services\PaymentSettlementService;
use Illuminate\Http\Request;

class DemoPaymentController
{
    public function __invoke(Request $request, Order $order, MarketplaceSettings $settings, PaymentSettlementService $settlements)
    {
        abort_unless($order->buyer_id === $request->user()->id, 403);
        abort_if($settings->razorpay()['key'] || $settings->razorpay()['secret'], 404);
        $payment = $order->payments()->latest()->firstOrFail();
        $settlements->capture($payment, 'demo-'.$order->id, ['event' => 'demo.payment.captured']);

        return redirect('/dashboard')->with('success', 'Demo payment captured. Your files are ready to download.');
    }
}
