<?php

namespace App\Http\Controllers;

use App\Models\Design;
use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Services\MarketplaceSettings;
use App\Services\PaymentSettlementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Razorpay\Api\Api;

class CheckoutController
{
    public function create(Request $request, Design $design, MarketplaceSettings $settings)
    {
        $this->ensureBuyable($design);

        return $this->createOrderResponse($request, collect([$design]), $settings);
    }

    public function createFromCart(Request $request, MarketplaceSettings $settings)
    {
        $cartItems = $request->user()->cartItems()->with('design')->get();
        abort_if($cartItems->isEmpty(), 422, 'Your cart is empty.');

        $designs = $cartItems->map(fn ($item) => $item->design)->filter();
        abort_if($designs->count() !== $cartItems->count(), 422, 'One or more cart designs are no longer available.');
        $designs->each(fn (Design $design) => $this->ensureBuyable($design));

        return $this->createOrderResponse($request, $designs, $settings);
    }

    public function cancel(Request $request, Order $order, PaymentSettlementService $settlements)
    {
        abort_unless($order->buyer_id === $request->user()->id, 403);

        $payment = $order->payments()->latest('id')->first();
        if ($payment) {
            $settlements->cancel($payment, [
                'event' => 'checkout.dismissed',
                'dismissed_at' => now()->toIso8601String(),
            ]);
        }

        return response()->json([
            'message' => 'Checkout cancelled. No wallet amount was credited.',
            'status' => $order->fresh()->status,
        ]);
    }
    private function createOrderResponse(Request $request, $designs, MarketplaceSettings $settings)
    {
        $designs->each(fn (Design $design) => $design->load('category'));

        $lines = $designs->map(function (Design $design) use ($settings) {
            $rule = $settings->commissionFor($design->category);
            $rawCommission = $rule['type'] === 'flat'
                ? (float) $rule['rate']
                : round(((float) $design->price * $rule['rate']) / 100, 2);
            $commissionAmount = max(0, min((float) $design->price, $rawCommission));

            return [
                'design' => $design,
                'price' => (float) $design->price,
                'commission_amount' => $commissionAmount,
                'vendor_amount' => (float) $design->price - $commissionAmount,
                'download_file_ids' => $design->files()->pluck('id')->all(),
            ];
        });

        $subtotal = $lines->sum('price');
        $commissionAmount = $lines->sum('commission_amount');
        $orderNumber = 'ST-'.now()->format('ymdHis').'-'.Str::upper(Str::random(4));

        $order = DB::transaction(function () use ($request, $lines, $orderNumber, $subtotal, $commissionAmount) {
            $order = Order::create([
                'buyer_id' => $request->user()->id,
                'order_number' => $orderNumber,
                'subtotal' => $subtotal,
                'commission_amount' => $commissionAmount,
                'total' => $subtotal,
                'status' => 'created',
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'design_id' => $line['design']->id,
                    'vendor_id' => $line['design']->vendor_id,
                    'price' => $line['price'],
                    'commission_amount' => $line['commission_amount'],
                    'vendor_amount' => $line['vendor_amount'],
                    'download_file_ids' => $line['download_file_ids'],
                ]);
            }

            PaymentTransaction::create([
                'order_id' => $order->id,
                'user_id' => $request->user()->id,
                'amount' => $subtotal,
                'status' => 'created',
            ]);

            return $order;
        });

        $gateway = $settings->razorpay();
        if (($gateway['key'] && ! $gateway['secret']) || (! $gateway['key'] && $gateway['secret'])) {
            $order->update(['status' => 'failed']);
            $order->payments()->latest()->first()?->update(['status' => 'failed', 'payload' => ['event' => 'gateway.configuration.incomplete']]);
            abort(503, 'Razorpay configuration is incomplete.');
        }

        $razorpayOrderId = null;
        if ($gateway['key'] && $gateway['secret']) {
            try {
                $api = new Api($gateway['key'], $gateway['secret']);
                $rz = $api->order->create([
                    'receipt' => $order->order_number,
                    'amount' => (int) round($order->total * 100),
                    'currency' => 'INR',
                ]);
                $order->update(['razorpay_order_id' => $rz['id']]);
                $order->payments()->latest()->first()?->update(['gateway_order_id' => $rz['id']]);
                $razorpayOrderId = $rz['id'];
            } catch (\Throwable $exception) {
                $order->update(['status' => 'failed']);
                $order->payments()->latest()->first()?->update(['status' => 'failed', 'payload' => ['event' => 'gateway.order.creation.failed']]);
                report($exception);

                return response()->json(['message' => 'Payment gateway could not be initialized. Please check Razorpay settings.'], 503);
            }
        }

        $payload = [
            'order' => $order->load(['buyer', 'items.design']),
            'razorpayOrderId' => $razorpayOrderId,
            'razorpayKey' => $gateway['key'],
            'demoMode' => ! $razorpayOrderId,
        ];

        if ($request->expectsJson()) {
            return response()->json($payload);
        }

        return Inertia::render('Checkout', $payload);
    }

    private function ensureBuyable(Design $design): void
    {
        abort_unless(
            $design->status === 'approved'
            && $design->category?->is_active
            && $design->files()->exists()
            && $design->vendor?->vendorProfile?->status === 'approved',
            404,
        );
    }
}
