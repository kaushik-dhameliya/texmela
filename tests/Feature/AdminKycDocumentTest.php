<?php

namespace Tests\Feature;

use App\Models\KycDocument;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminKycDocumentTest extends TestCase
{
    use RefreshDatabase;

    public function test_vendor_management_permission_can_download_kyc_without_admin_role(): void
    {
        Storage::fake('private');
        $vendor = User::factory()->create();
        Role::firstOrCreate(['name' => 'vendor', 'guard_name' => 'web']);
        $vendor->assignRole('vendor');
        VendorProfile::create(['user_id' => $vendor->id, 'store_name' => 'KYC Studio', 'slug' => 'kyc-download-studio', 'status' => 'pending', 'kyc_status' => 'pending']);
        Storage::disk('private')->put('kyc/pan.pdf', 'document');
        $document = KycDocument::create(['vendor_id' => $vendor->id, 'document_type' => 'pan', 'document_number' => 'PAN123', 'file_path' => 'kyc/pan.pdf', 'status' => 'pending']);
        $role = Role::create(['name' => 'kyc reviewer', 'guard_name' => 'web']);
        $permission = Permission::firstOrCreate(['name' => 'manage vendors', 'guard_name' => 'web']);
        $role->givePermissionTo($permission);
        $staff = User::factory()->create();
        $staff->assignRole($role);

        $this->actingAs($staff)->get('/admin/kyc-documents/'.$document->id.'/download')->assertOk();
    }
}
