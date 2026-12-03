<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\VendorProfile;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class WithdrawalBankDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_withdrawal_requires_complete_bank_details(): void
    {
        Role::firstOrCreate(['name' => 'vendor', 'guard_name' => 'web']);
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        VendorProfile::create(['user_id' => $vendor->id, 'store_name' => 'No Bank Studio', 'slug' => 'no-bank-studio', 'status' => 'approved', 'kyc_status' => 'approved']);
        Wallet::create(['vendor_id' => $vendor->id, 'balance' => 250, 'lifetime_earnings' => 250]);

        $this->actingAs($vendor)->post('/vendor/withdrawals', ['amount' => 100])->assertSessionHasErrors('message');
        $this->assertDatabaseCount('withdrawal_requests', 0);
        $this->assertEquals(250.0, (float) $vendor->fresh()->wallet->balance);
    }
}
