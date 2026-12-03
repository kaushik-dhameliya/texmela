<?php

namespace Tests\Feature;

use App\Mail\KycReviewMail;
use App\Models\KycDocument;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class KycVersioningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'vendor', 'guard_name' => 'web']);
    }

    public function test_old_kyc_decision_cannot_overwrite_latest_document_status(): void
    {
        Mail::fake();
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $profile = VendorProfile::create(['user_id' => $vendor->id, 'store_name' => 'KYC Studio', 'slug' => 'kyc-studio', 'status' => 'approved', 'kyc_status' => 'pending']);
        $old = KycDocument::create(['vendor_id' => $vendor->id, 'document_type' => 'pan', 'document_number' => 'OLD123', 'file_path' => 'kyc/old.pdf', 'status' => 'pending']);
        $old->update(['status' => 'approved']);
        $this->assertSame('approved', $profile->fresh()->kyc_status, 'after first approval');
        $latest = KycDocument::create(['vendor_id' => $vendor->id, 'document_type' => 'pan', 'document_number' => 'NEW456', 'file_path' => 'kyc/new.pdf', 'status' => 'pending']);
        VendorProfile::whereKey($profile->id)->update(['kyc_status' => 'pending']);
        $old->update(['status' => 'rejected']);
        $this->assertSame('pending', $profile->fresh()->kyc_status, 'after old decision');
        $latest->update(['status' => 'approved']);
        $this->assertSame('approved', $profile->fresh()->kyc_status, 'after latest decision');
        Mail::assertSent(KycReviewMail::class, 3);
    }
}
