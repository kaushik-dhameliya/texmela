<?php

namespace Tests\Feature;

use App\Models\KycDocument;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class VendorProfileFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'vendor', 'guard_name' => 'web']);
    }

    public function test_verified_vendor_can_update_bank_profile_without_reuploading_kyc(): void
    {
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        $profile = VendorProfile::create(['user_id' => $vendor->id, 'store_name' => 'Studio', 'slug' => 'studio', 'status' => 'approved', 'kyc_status' => 'approved', 'pan_number' => 'ABCDE1234F', 'bank_account_name' => 'Old Name', 'bank_account_number' => '123', 'bank_ifsc' => 'OLD0001', 'bank_name' => 'Old Bank']);
        KycDocument::create(['vendor_id' => $vendor->id, 'document_type' => 'pan', 'document_number' => 'ABCDE1234F', 'file_path' => 'kyc/existing.pdf', 'status' => 'approved']);
        $response = $this->actingAs($vendor)->post('/vendor/profile', ['store_name' => 'Updated Studio', 'bio' => 'New bio', 'phone' => '9999999999', 'pan_number' => 'ABCDE1234F', 'gst_number' => '', 'bank_account_name' => 'New Name', 'bank_account_number' => '456', 'bank_ifsc' => 'NEW0001', 'bank_name' => 'New Bank', 'document_type' => 'pan', 'document_number' => 'ABCDE1234F']);
        $response->assertRedirect('/dashboard');
        $this->assertSame('pending', $profile->fresh()->status);
        $this->assertSame('approved', $profile->fresh()->kyc_status);
        $this->assertDatabaseCount('kyc_documents', 1);
        $this->assertSame('New Bank', $profile->fresh()->bank_name);
    }

    public function test_vendor_without_precreated_profile_can_submit_onboarding(): void
    {
        $vendor = User::factory()->create(['name' => 'New Studio']);
        $vendor->assignRole('vendor');
        $this->assertDatabaseCount('vendor_profiles', 0);
        $response = $this->actingAs($vendor)->post('/vendor/profile', ['store_name' => 'New Studio', 'bio' => 'Embroidery artist', 'phone' => '9999999999', 'pan_number' => 'ABCDE1234F', 'gst_number' => '', 'bank_account_name' => 'New Studio', 'bank_account_number' => '123456', 'bank_ifsc' => 'TEST0001', 'bank_name' => 'Demo Bank', 'document_type' => 'pan', 'document_number' => 'ABCDE1234F', 'document_file' => UploadedFile::fake()->create('pan.pdf', 100, 'application/pdf')]);
        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('vendor_profiles', ['user_id' => $vendor->id, 'status' => 'pending']);
        $this->assertDatabaseHas('kyc_documents', ['vendor_id' => $vendor->id, 'status' => 'pending']);
    }
}
