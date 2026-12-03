<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Models\User;
use App\Services\PaymentSettlementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentFailureTest extends TestCase
{
    use RefreshDatabase;

    public function test_failed_payment_marks_unpaid_order_failed(): void
    {
        $buyer = User::factory()->create();
        $order = Order::create(['buyer_id' => $buyer->id, 'order_number' => 'FAIL-1', 'subtotal' => 100, 'commission_amount' => 10, 'total' => 100, 'status' => 'created']);
        $payment = PaymentTransaction::create(['order_id' => $order->id, 'user_id' => $buyer->id, 'amount' => 100, 'status' => 'authorized']);

        app(PaymentSettlementService::class)->fail($payment, ['event' => 'payment.failed']);

        $this->assertSame('failed', $payment->fresh()->status);
        $this->assertSame('failed', $order->fresh()->status);
    }
}
