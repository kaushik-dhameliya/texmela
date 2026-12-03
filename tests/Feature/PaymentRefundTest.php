<?php

namespace Tests\Feature;

use App\Mail\PaymentRefundMail;
use App\Models\Category;
use App\Models\Design;
use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Models\User;
use App\Models\Wallet;
use App\Services\PaymentRefundService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PaymentRefundTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
    }

    #[Test]
    public function demo_refund_reverses_vendor_and_commission_wallets_once(): void
    {
        config(['services.razorpay.key' => null, 'services.razorpay.secret' => null]);
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $vendor = User::factory()->create();
        $buyer = User::factory()->create();
        $category = Category::create(['name' => 'Refund Test', 'slug' => 'refund-test', 'is_active' => true]);
        $design = Design::create(['vendor_id' => $vendor->id, 'category_id' => $category->id, 'title' => 'Refund Design', 'slug' => 'refund-design', 'description' => 'Test', 'cover_image' => 'refund.jpg', 'price' => 100, 'status' => 'approved']);
        $order = Order::create(['buyer_id' => $buyer->id, 'order_number' => 'REFUND-100', 'subtotal' => 100, 'commission_amount' => 10, 'total' => 100, 'status' => 'paid']);
        $item = $order->items()->create(['design_id' => $design->id, 'vendor_id' => $vendor->id, 'price' => 100, 'commission_amount' => 10, 'vendor_amount' => 90]);
        $payment = PaymentTransaction::create(['order_id' => $order->id, 'user_id' => $buyer->id, 'amount' => 100, 'status' => 'captured', 'gateway_payment_id' => 'demo-payment']);
        Wallet::create(['vendor_id' => $vendor->id, 'balance' => 90, 'lifetime_earnings' => 90]);
        Wallet::create(['vendor_id' => $admin->id, 'balance' => 10, 'lifetime_earnings' => 10]);

        Mail::fake();
        $service = app(PaymentRefundService::class);
        $service->refund($payment, 'Buyer requested a refund.');
        $service->refund($payment, 'Duplicate webhook/admin retry.');

        $this->assertSame('refunded', $payment->fresh()->status);
        $this->assertSame('refunded', $order->fresh()->status);
        $this->assertEquals(0.0, (float) $vendor->fresh()->wallet->balance);
        $this->assertEquals(0.0, (float) $admin->fresh()->wallet->balance);
        $this->assertDatabaseCount('wallet_transactions', 2);
        $this->assertSame('demo', $payment->fresh()->payload['refund']['mode']);
        Mail::assertSent(PaymentRefundMail::class, fn ($mail): bool => $mail->reason === 'Buyer requested a refund.');
        $this->assertSame($item->id, $order->fresh()->items->first()->id);
    }

    #[Test]
    public function refund_is_rejected_when_wallet_reconciliation_is_not_possible(): void
    {
        config(['services.razorpay.key' => null, 'services.razorpay.secret' => null]);
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $vendor = User::factory()->create();
        $buyer = User::factory()->create();
        $category = Category::create(['name' => 'Refund Guard', 'slug' => 'refund-guard', 'is_active' => true]);
        $design = Design::create(['vendor_id' => $vendor->id, 'category_id' => $category->id, 'title' => 'Guard Design', 'slug' => 'guard-design', 'description' => 'Test', 'cover_image' => 'guard.jpg', 'price' => 100, 'status' => 'approved']);
        $order = Order::create(['buyer_id' => $buyer->id, 'order_number' => 'REFUND-101', 'subtotal' => 100, 'commission_amount' => 10, 'total' => 100, 'status' => 'paid']);
        $order->items()->create(['design_id' => $design->id, 'vendor_id' => $vendor->id, 'price' => 100, 'commission_amount' => 10, 'vendor_amount' => 90]);
        $payment = PaymentTransaction::create(['order_id' => $order->id, 'user_id' => $buyer->id, 'amount' => 100, 'status' => 'captured']);
        Wallet::create(['vendor_id' => $vendor->id, 'balance' => 20, 'lifetime_earnings' => 90]);
        Wallet::create(['vendor_id' => $admin->id, 'balance' => 10, 'lifetime_earnings' => 10]);

        try {
            app(PaymentRefundService::class)->refund($payment, 'Insufficient balance test.');
            $this->fail('A refund with insufficient wallet balance should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('wallet balance', $exception->getMessage());
        }

        $this->assertSame('captured', $payment->fresh()->status);
        $this->assertSame('paid', $order->fresh()->status);
    }
}
