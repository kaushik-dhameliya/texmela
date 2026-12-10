<?php

namespace Tests\Feature;

use App\Filament\Resources\VendorProfiles\VendorProfileResource;
use App\Mail\DesignReviewMail;
use App\Mail\KycReviewMail;
use App\Mail\NewDesignSubmissionMail;
use App\Mail\NewVendorRegistrationMail;
use App\Mail\VendorReviewMail;
use App\Models\Category;
use App\Models\Design;
use App\Models\DesignFile;
use App\Models\KycDocument;
use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Models\PlatformSetting;
use App\Models\User;
use App\Models\VendorProfile;
use App\Models\Wallet;
use App\Models\WithdrawalRequest;
use App\Services\PaymentSettlementService;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class MarketplaceFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'vendor', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'buyer', 'guard_name' => 'web']);
    }

    public function test_payment_capture_credits_vendor_and_admin_commission_once_even_when_replayed(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        VendorProfile::create(['user_id' => $vendor->id, 'store_name' => 'Test Studio', 'slug' => 'test-studio', 'status' => 'approved', 'kyc_status' => 'approved']);
        $buyer = User::factory()->create();
        $buyer->assignRole('buyer');
        $category = Category::create(['name' => 'Test', 'slug' => 'test', 'is_active' => true]);
        $design = Design::create(['vendor_id' => $vendor->id, 'category_id' => $category->id, 'title' => 'Test Design', 'slug' => 'test-design', 'description' => 'Test', 'cover_image' => 'test.jpg', 'price' => 100, 'status' => 'approved']);
        $order = Order::create(['buyer_id' => $buyer->id, 'order_number' => 'TEST-'.uniqid(), 'subtotal' => 100, 'commission_amount' => 10, 'total' => 100, 'status' => 'created']);
        $order->items()->create(['design_id' => $design->id, 'vendor_id' => $vendor->id, 'price' => 100, 'commission_amount' => 10, 'vendor_amount' => 90]);
        $payment = PaymentTransaction::create(['order_id' => $order->id, 'user_id' => $buyer->id, 'amount' => 100, 'status' => 'created']);
        $service = app(PaymentSettlementService::class);
        $service->capture($payment, 'pay_test', ['event' => 'payment.captured']);
        $service->capture($payment, 'pay_test', ['event' => 'payment.captured']);
        $this->assertSame('paid', $order->fresh()->status);
        $this->assertSame('captured', $payment->fresh()->status);
        $this->assertDatabaseCount('wallet_transactions', 2);
        $this->assertEquals(90.0, (float) $vendor->fresh()->wallet->balance);
        $this->assertEquals(10.0, (float) $admin->fresh()->wallet->balance);
        $this->assertDatabaseHas('wallet_transactions', ['reference' => 'commission-order-'.$order->id.'-item-'.$order->items()->first()->id]);
    }

    public function test_buyer_cannot_open_vendor_profile_screen(): void
    {
        $buyer = User::factory()->create();
        $buyer->assignRole('buyer');
        $this->actingAs($buyer)->get('/vendor/profile/edit')->assertForbidden();
    }

    public function test_new_vendor_registration_notifies_the_configured_admin(): void
    {
        Mail::fake();
        config(['mail.admin_address' => 'admin@example.test']);
        $vendor = User::factory()->create(['email' => 'new-vendor@example.test']);
        $vendor->assignRole('vendor');

        $profile = VendorProfile::create([
            'user_id' => $vendor->id,
            'store_name' => 'New Vendor Studio',
            'slug' => 'new-vendor-studio',
            'status' => 'pending',
            'kyc_status' => 'pending',
        ]);

        Mail::assertSent(NewVendorRegistrationMail::class, fn (NewVendorRegistrationMail $mail): bool => $mail->profile->is($profile) && $mail->hasTo('admin@example.test'));
    }

    public function test_new_design_submission_notifies_the_configured_admin(): void
    {
        Mail::fake();
        Storage::fake('public');
        Storage::fake('private');
        config(['mail.admin_address' => 'admin@example.test']);
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $category = Category::create(['name' => 'Submission Test', 'slug' => 'submission-test', 'is_active' => true]);

        $response = $this->actingAs($vendor)->post('/vendor/designs', [
            'title' => 'New Submission',
            'details' => '',
            'price' => 50,
            'category_id' => $category->id,
            'area' => '200mm',
            'needle_count' => 3,
            'supported_formats' => ['DST'],
            'cover_image' => UploadedFile::fake()->image('cover.jpg'),
            'archive_file' => UploadedFile::fake()->create('submission.zip', 10, 'application/zip'),
        ]);

        $response->assertRedirect('/dashboard');
        $design = Design::where('title', 'New Submission')->firstOrFail();
        $this->assertMatchesRegularExpression('/^TXM-\\d{8}-[A-Z0-9]{6}$/', (string) $design->design_code);
        Mail::assertSent(NewDesignSubmissionMail::class, fn (NewDesignSubmissionMail $mail): bool => $mail->design->is($design) && $mail->hasTo('admin@example.test'));
    }

    public function test_vendor_can_submit_duplicate_design_titles_with_unique_codes(): void
    {
        Mail::fake();
        Storage::fake('public');
        Storage::fake('private');
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $category = Category::create(['name' => 'Duplicate Test', 'slug' => 'duplicate-test', 'is_active' => true]);
        $payload = [
            'title' => 'Same Design Name',
            'details' => 'A design with a unique title.',
            'price' => 50,
            'category_id' => $category->id,
            'area' => '200mm',
            'needle_count' => 3,
            'supported_formats' => ['DST'],
            'cover_image' => UploadedFile::fake()->image('cover.jpg'),
            'archive_file' => UploadedFile::fake()->create('submission.zip', 10, 'application/zip'),
        ];

        $this->actingAs($vendor)->post('/vendor/designs', $payload)->assertRedirect('/dashboard');
        $response = $this->actingAs($vendor)->post('/vendor/designs', $payload);

        $response->assertRedirect('/dashboard');
        $designs = Design::where('title', 'Same Design Name')->latest('id')->get();
        $this->assertCount(2, $designs);
        $this->assertNotSame($designs[0]->design_code, $designs[1]->design_code);
    }

    public function test_vendor_navigation_badge_counts_profiles_waiting_for_approval(): void
    {
        Mail::fake();
        $pendingVendor = User::factory()->create();
        $pendingVendor->assignRole('vendor');
        VendorProfile::create([
            'user_id' => $pendingVendor->id,
            'store_name' => 'Pending Vendor Studio',
            'slug' => 'pending-vendor-studio',
            'status' => 'pending',
            'kyc_status' => 'pending',
        ]);

        $approvedVendor = User::factory()->create();
        $approvedVendor->assignRole('vendor');
        VendorProfile::create([
            'user_id' => $approvedVendor->id,
            'store_name' => 'Approved Vendor Studio',
            'slug' => 'approved-vendor-studio',
            'status' => 'approved',
            'kyc_status' => 'approved',
        ]);

        $this->assertSame('1', VendorProfileResource::getNavigationBadge());
    }

    public function test_only_a_paid_buyer_can_download_private_design_files(): void
    {
        Storage::fake('private');
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $buyer = User::factory()->create();
        $buyer->assignRole('buyer');
        $other = User::factory()->create();
        $other->assignRole('buyer');
        $category = Category::create(['name' => 'Download Test', 'slug' => 'download-test', 'is_active' => true]);
        $design = Design::create(['vendor_id' => $vendor->id, 'category_id' => $category->id, 'title' => 'Download Test', 'slug' => 'download-test', 'description' => 'Test', 'cover_image' => 'test.jpg', 'price' => 50, 'status' => 'approved']);
        $file = DesignFile::create(['design_id' => $design->id, 'format' => 'ZIP', 'original_name' => 'download-test.zip', 'file_path' => 'designs/download-test.zip']);
        Storage::disk('private')->put($file->file_path, 'demo payload');
        $order = Order::create(['buyer_id' => $buyer->id, 'order_number' => 'DOWNLOAD-'.uniqid(), 'subtotal' => 50, 'commission_amount' => 5, 'total' => 50, 'status' => 'paid']);
        $order->items()->create(['design_id' => $design->id, 'vendor_id' => $vendor->id, 'price' => 50, 'commission_amount' => 5, 'vendor_amount' => 45]);
        $this->actingAs($buyer)->get('/downloads/'.$file->id)->assertOk();
        $this->actingAs($other)->get('/downloads/'.$file->id)->assertForbidden();
    }

    public function test_rejected_withdrawal_returns_reserved_amount_once(): void
    {
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        VendorProfile::create(['user_id' => $vendor->id, 'store_name' => 'Payout Studio', 'slug' => 'payout-studio', 'status' => 'approved', 'kyc_status' => 'approved', 'bank_account_name' => 'Studio', 'bank_account_number' => '1234', 'bank_ifsc' => 'TEST0001', 'bank_name' => 'Demo Bank']);
        Wallet::create(['vendor_id' => $vendor->id, 'balance' => 500, 'lifetime_earnings' => 500]);
        $withdrawal = WithdrawalRequest::create(['vendor_id' => $vendor->id, 'amount' => 200, 'status' => 'pending', 'bank_snapshot' => '{}']);
        app(WalletService::class)->debit($vendor, 200, 'withdrawal-'.$withdrawal->id, 'Amount reserved for manual payout.');
        $this->assertEquals(300.0, (float) $vendor->fresh()->wallet->balance);
        $withdrawal->update(['status' => 'rejected', 'processed_at' => now()]);
        $withdrawal->refresh();
        $this->assertSame('rejected', $withdrawal->status);
        $this->assertEquals(500.0, (float) $vendor->fresh()->wallet->balance);
        $this->assertDatabaseCount('wallet_transactions', 2);
        $this->assertDatabaseHas('wallet_transactions', ['reference' => 'withdrawal-'.$withdrawal->id.'-reversal']);
        $withdrawal->update(['admin_note' => 'Reviewed']);
        $this->assertDatabaseCount('wallet_transactions', 2);
    }

    public function test_vendor_can_edit_own_design_without_destroying_previous_buyer_file(): void
    {
        Storage::fake('private');
        Storage::fake('public');
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $other = User::factory()->create();
        $other->assignRole('vendor');
        $category = Category::create(['name' => 'Edit Test', 'slug' => 'edit-test', 'is_active' => true]);
        $design = Design::create(['vendor_id' => $vendor->id, 'category_id' => $category->id, 'title' => 'Original Design', 'slug' => 'original-design', 'description' => 'Original', 'cover_image' => 'covers/original.jpg', 'price' => 100, 'status' => 'approved']);
        $oldPath = 'design-files/original.zip';
        Storage::disk('private')->put($oldPath, 'old buyer file');
        $old = $design->files()->create(['format' => 'ZIP', 'original_name' => 'original.zip', 'file_path' => $oldPath, 'file_size' => 15, 'is_active' => true]);
        $this->actingAs($other)->get('/vendor/designs/'.$design->slug.'/edit')->assertForbidden();
        $response = $this->actingAs($vendor)->post('/vendor/designs/'.$design->slug, ['title' => 'Updated Design', 'description' => 'Updated', 'price' => 125, 'category_id' => $category->id, 'files' => [UploadedFile::fake()->create('updated.zip', 20, 'application/zip')]]);
        $response->assertRedirect('/dashboard');
        $this->assertSame('pending_review', $design->fresh()->status);
        $this->assertFalse((bool) $old->fresh()->is_active);
        $this->assertDatabaseHas('design_files', ['design_id' => $design->id, 'format' => 'ZIP', 'is_active' => 0, 'file_path' => $oldPath]);
        $this->assertDatabaseHas('design_files', ['design_id' => $design->id, 'format' => 'ZIP', 'is_active' => 1, 'original_name' => 'updated.zip']);
        Storage::disk('private')->assertExists($oldPath);
    }

    public function test_review_decisions_update_statuses_and_send_vendor_notifications(): void
    {
        Mail::fake();
        $vendor = User::factory()->create(['email' => 'vendor-review@example.test']);
        $vendor->assignRole('vendor');
        $profile = VendorProfile::create(['user_id' => $vendor->id, 'store_name' => 'Review Studio', 'slug' => 'review-studio', 'status' => 'pending', 'kyc_status' => 'pending']);
        $kyc = KycDocument::create(['vendor_id' => $vendor->id, 'document_type' => 'pan', 'document_number' => 'ABCDE1234F', 'file_path' => 'kyc/review.pdf', 'status' => 'pending']);
        $kyc->update(['status' => 'approved']);
        $this->assertSame('approved', $vendor->fresh()->vendorProfile->kyc_status);
        Mail::assertSent(KycReviewMail::class, fn ($mail) => $mail->decision === 'approved');
        $profile->update(['status' => 'approved']);
        Mail::assertSent(VendorReviewMail::class, fn ($mail) => $mail->decision === 'approved');
        $category = Category::create(['name' => 'Review Test', 'slug' => 'review-test', 'is_active' => true]);
        $design = Design::create(['vendor_id' => $vendor->id, 'category_id' => $category->id, 'title' => 'Review Design', 'slug' => 'review-design', 'description' => 'Review', 'cover_image' => 'review.jpg', 'price' => 25, 'status' => 'pending_review']);
        $design->update(['status' => 'rejected', 'review_note' => 'Please revise the stitch density.']);
        Mail::assertSent(DesignReviewMail::class, fn ($mail) => $mail->decision === 'rejected');
        $this->assertSame('Please revise the stitch density.', $design->fresh()->review_note);
    }

    public function test_razorpay_webhook_rejects_amount_mismatch_records_history_and_deduplicates(): void
    {
        $buyer = User::factory()->create();
        $buyer->assignRole('buyer');
        foreach ([['key' => 'razorpay_key', 'value' => 'rzp_test_key'], ['key' => 'razorpay_secret', 'value' => 'gateway-test-secret'], ['key' => 'razorpay_webhook_secret', 'value' => 'webhook-test-secret']] as $setting) {
            PlatformSetting::create(['key' => $setting['key'], 'value' => $setting['value'], 'group' => 'payments', 'is_public' => false]);
        }
        $payment = PaymentTransaction::create(['user_id' => $buyer->id, 'amount' => 100, 'status' => 'created', 'gateway_order_id' => 'order_mismatch']);
        $mismatchPayload = ['event' => 'payment.captured', 'payload' => ['payment' => ['entity' => ['id' => 'pay_bad', 'order_id' => 'order_mismatch', 'amount' => 9999]]]];
        $mismatchSignature = hash_hmac('sha256', json_encode($mismatchPayload), 'webhook-test-secret');
        $this->withHeaders(['X-Razorpay-Event-Id' => 'evt_mismatch', 'X-Razorpay-Signature' => $mismatchSignature])->postJson('/razorpay/webhook', $mismatchPayload)->assertStatus(422);
        $this->assertSame('created', $payment->fresh()->status);
        $failed = PaymentTransaction::create(['user_id' => $buyer->id, 'amount' => 100, 'status' => 'created', 'gateway_order_id' => 'order_failed']);
        $failedPayload = ['event' => 'payment.failed', 'payload' => ['payment' => ['entity' => ['id' => 'pay_failed', 'order_id' => 'order_failed', 'amount' => 10000]]]];
        $failedSignature = hash_hmac('sha256', json_encode($failedPayload), 'webhook-test-secret');
        $this->withHeaders(['X-Razorpay-Event-Id' => 'evt_failed', 'X-Razorpay-Signature' => $failedSignature])->postJson('/razorpay/webhook', $failedPayload)->assertOk();
        $this->assertSame('failed', $failed->fresh()->status);
        $this->assertDatabaseCount('payment_webhook_events', 2);
        $this->withHeaders(['X-Razorpay-Event-Id' => 'evt_failed', 'X-Razorpay-Signature' => $failedSignature])->postJson('/razorpay/webhook', $failedPayload)->assertOk()->assertJson(['duplicate' => true]);
        $this->assertDatabaseCount('payment_webhook_events', 2);
    }

    public function test_only_approved_vendor_profiles_have_public_storefronts(): void
    {
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $profile = VendorProfile::create(['user_id' => $vendor->id, 'store_name' => 'Public Studio', 'slug' => 'public-studio', 'status' => 'pending', 'kyc_status' => 'pending']);
        $this->get('/vendors/public-studio')->assertNotFound();
        $profile->update(['status' => 'approved']);
        $category = Category::create(['name' => 'Store Test', 'slug' => 'store-test', 'is_active' => true]);
        Design::create(['vendor_id' => $vendor->id, 'category_id' => $category->id, 'title' => 'Store Design', 'slug' => 'store-design', 'description' => 'Public', 'cover_image' => 'store.jpg', 'price' => 30, 'status' => 'approved']);
        $this->get('/vendors/public-studio')->assertOk();
    }

    public function test_kyc_documents_are_only_downloadable_by_authorized_admins(): void
    {
        Storage::fake('private');
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $buyer = User::factory()->create();
        $buyer->assignRole('buyer');
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $permission = Permission::firstOrCreate(['name' => 'manage vendors', 'guard_name' => 'web']);
        $admin->givePermissionTo($permission);
        $path = 'kyc/private-proof.pdf';
        Storage::disk('private')->put($path, 'private proof');
        $document = KycDocument::create(['vendor_id' => $vendor->id, 'document_type' => 'pan', 'document_number' => 'ABCDE1234F', 'file_path' => $path, 'status' => 'pending']);
        $this->actingAs($buyer)->get('/admin/kyc-documents/'.$document->id.'/download')->assertForbidden();
        $this->actingAs($admin)->get('/admin/kyc-documents/'.$document->id.'/download')->assertOk();
    }

    public function test_withdrawal_request_requires_approved_kyc_and_vendor_profile_and_reserves_wallet_balance(): void
    {
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $profile = VendorProfile::create(['user_id' => $vendor->id, 'store_name' => 'Withdrawal Studio', 'slug' => 'withdrawal-studio', 'status' => 'pending', 'kyc_status' => 'pending', 'bank_account_name' => 'Studio', 'bank_account_number' => '1234', 'bank_ifsc' => 'TEST0001', 'bank_name' => 'Demo Bank']);
        Wallet::create(['vendor_id' => $vendor->id, 'balance' => 300, 'lifetime_earnings' => 300]);
        $first = $this->actingAs($vendor)->post('/vendor/withdrawals', ['amount' => 100]);
        $first->assertSessionHasErrors('message');
        $profile->update(['status' => 'approved', 'kyc_status' => 'approved']);
        $vendor = $vendor->fresh();
        $response = $this->actingAs($vendor)->post('/vendor/withdrawals', ['amount' => 100]);
        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('withdrawal_requests', ['vendor_id' => $vendor->id, 'amount' => 100, 'status' => 'pending']);
        $this->assertEquals(200.0, (float) $vendor->fresh()->wallet->balance);
    }

    public function test_admin_can_manage_dynamic_roles_but_vendor_cannot(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $permission = Permission::firstOrCreate(['name' => 'manage roles', 'guard_name' => 'web']);
        $manageUsers = Permission::firstOrCreate(['name' => 'manage users', 'guard_name' => 'web']);
        $admin->givePermissionTo([$permission, $manageUsers]);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $admin = $admin->fresh();
        $this->assertTrue($admin->can('manage roles'));
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $this->assertFalse($vendor->can('manage roles'));
    }

    public function test_approved_design_is_hidden_when_vendor_profile_is_not_approved(): void
    {
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $profile = VendorProfile::create(['user_id' => $vendor->id, 'store_name' => 'Hidden Studio', 'slug' => 'hidden-studio', 'status' => 'rejected', 'kyc_status' => 'pending']);
        $category = Category::create(['name' => 'Visibility Test', 'slug' => 'visibility-test', 'is_active' => true]);
        $design = Design::create(['vendor_id' => $vendor->id, 'category_id' => $category->id, 'title' => 'Hidden Design', 'slug' => 'hidden-design', 'description' => 'Hidden', 'cover_image' => 'hidden.jpg', 'price' => 25, 'status' => 'approved']);
        DesignFile::create(['design_id' => $design->id, 'format' => 'DST', 'original_name' => 'hidden.dst', 'file_path' => 'hidden.dst', 'is_active' => true, 'review_status' => 'approved']);
        $this->get('/designs')->assertOk();
        $this->get('/designs/'.$design->slug)->assertNotFound();
        $profile->update(['status' => 'approved']);
        $this->get('/designs/'.$design->slug)->assertOk();
    }
}
