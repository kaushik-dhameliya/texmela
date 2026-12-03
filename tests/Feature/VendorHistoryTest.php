<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\VendorProfile;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class VendorHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_vendor_can_view_private_wallet_and_payout_history(): void
    {
        Role::firstOrCreate(['name' => 'vendor', 'guard_name' => 'web']);
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        VendorProfile::create(['user_id' => $vendor->id, 'store_name' => 'History Studio', 'slug' => 'history-studio', 'status' => 'approved', 'kyc_status' => 'approved']);
        Wallet::create(['vendor_id' => $vendor->id, 'balance' => 125, 'lifetime_earnings' => 300, 'lifetime_withdrawn' => 175]);

        $this->actingAs($vendor)->get('/vendor/withdrawals')->assertOk()->assertInertia(fn ($page) => $page->component('Vendor/WithdrawalHistory')->has('withdrawals')->has('transactions'));
    }

    public function test_buyer_cannot_view_vendor_financial_history(): void
    {
        Role::firstOrCreate(['name' => 'buyer', 'guard_name' => 'web']);
        $buyer = User::factory()->create();
        $buyer->assignRole('buyer');

        $this->actingAs($buyer)->get('/vendor/withdrawals')->assertForbidden();
    }
}
