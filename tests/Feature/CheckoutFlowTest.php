<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Design;
use App\Models\Order;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CheckoutFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach (['admin', 'vendor', 'buyer'] as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }
    }

    public function test_buyer_checkout_capture_credits_wallets_and_unlocks_download(): void
    {
        Storage::fake('private');
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        VendorProfile::create(['user_id' => $vendor->id, 'store_name' => 'Demo Studio', 'slug' => 'demo-studio', 'status' => 'approved', 'kyc_status' => 'approved']);
        $buyer = User::factory()->create();
        $buyer->assignRole('buyer');
        $category = Category::create(['name' => 'Checkout', 'slug' => 'checkout', 'is_active' => true]);
        $design = Design::create(['vendor_id' => $vendor->id, 'category_id' => $category->id, 'title' => 'Checkout Design', 'slug' => 'checkout-design', 'description' => 'Demo', 'cover_image' => 'cover.jpg', 'price' => 100, 'status' => 'approved']);
        $file = $design->files()->create(['format' => 'DST', 'original_name' => 'checkout.dst', 'file_path' => 'demo/checkout.dst', 'file_size' => 12, 'is_active' => true]);
        Storage::disk('private')->put($file->file_path, 'stitch data');

        $checkout = $this->actingAs($buyer)->post('/designs/'.$design->slug.'/checkout');
        $checkout->assertOk()->assertInertia(fn ($page) => $page->component('Checkout')->where('demoMode', true));
        $order = Order::latest('id')->firstOrFail();
        $this->assertSame('created', $order->status);

        $this->actingAs($buyer)->post('/checkout/'.$order->id.'/demo-capture')->assertRedirect('/dashboard');
        $this->assertSame('paid', $order->fresh()->status);
        $this->assertEquals(90.0, (float) $vendor->fresh()->wallet->balance);
        $this->assertEquals(10.0, (float) $admin->fresh()->wallet->balance);
        $this->assertSame([$file->id], $order->fresh()->items->first()->download_file_ids);
        $this->actingAs($buyer)->get('/downloads/'.$file->id)->assertOk();
        $newVersion = $design->fileHistory()->create(['format' => 'DST', 'original_name' => 'new-checkout.dst', 'file_path' => 'demo/new-checkout.dst', 'file_size' => 12, 'is_active' => true, 'review_status' => 'pending']);
        Storage::disk('private')->put($newVersion->file_path, 'new stitch data');
        $this->actingAs($buyer)->get('/downloads/'.$newVersion->id)->assertForbidden();
    }
}
