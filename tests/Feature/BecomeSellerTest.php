<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BecomeSellerTest extends TestCase
{
    use RefreshDatabase;

    private function createBuyerAndVendorRoles(): void
    {
        Role::firstOrCreate(['name' => 'buyer', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'vendor', 'guard_name' => 'web']);
    }

    public function test_buyer_can_become_a_vendor_and_receive_a_pending_vendor_profile(): void
    {
        $this->createBuyerAndVendorRoles();
        $buyer = User::factory()->create(['name' => 'Creative Studio']);
        $buyer->assignRole('buyer');

        $response = $this->actingAs($buyer)->post('/account/become-seller');

        $response->assertRedirect('/dashboard');
        $this->assertTrue($buyer->fresh()->hasRole('vendor'));
        $this->assertFalse($buyer->fresh()->hasRole('buyer'));
        $this->assertDatabaseHas('vendor_profiles', [
            'user_id' => $buyer->id,
            'store_name' => 'Creative Studio',
            'slug' => 'creative-studio-'.$buyer->id,
            'status' => 'pending',
            'kyc_status' => 'pending',
        ]);
    }

    public function test_non_buyer_cannot_use_the_become_seller_endpoint(): void
    {
        $this->createBuyerAndVendorRoles();
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');

        $response = $this->actingAs($vendor)->post('/account/become-seller');

        $response->assertForbidden();
        $this->assertDatabaseCount('vendor_profiles', 0);
    }
}
