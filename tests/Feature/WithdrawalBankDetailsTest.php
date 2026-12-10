<?php

namespace Tests\Feature;

use App\Models\PlatformSetting;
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

    public function test_withdrawal_requires_the_configured_minimum_wallet_balance(): void
    {
        Role::firstOrCreate(['name' => 'vendor', 'guard_name' => 'web']);
        PlatformSetting::create(['key' => 'minimum_withdrawal_balance', 'value' => '1000', 'group' => 'payments', 'is_public' => false]);
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        VendorProfile::create([
            'user_id' => $vendor->id,
            'store_name' => 'Minimum Balance Studio',
            'slug' => 'minimum-balance-studio',
            'status' => 'approved',
            'kyc_status' => 'approved',
            'bank_account_name' => 'Studio',
            'bank_account_number' => '1234',
            'bank_ifsc' => 'TEST0001',
            'bank_name' => 'Demo Bank',
        ]);
        $wallet = Wallet::create(['vendor_id' => $vendor->id, 'balance' => 500, 'lifetime_earnings' => 500]);

        $this->actingAs($vendor)->post('/vendor/withdrawals', ['amount' => 100])->assertSessionHasErrors('message');
        $this->assertDatabaseCount('withdrawal_requests', 0);

        $wallet->update(['balance' => 1000]);
        $vendor->refresh();
        $this->actingAs($vendor)->post('/vendor/withdrawals', ['amount' => 100])->assertRedirect('/dashboard');
        $this->assertDatabaseHas('withdrawal_requests', ['vendor_id' => $vendor->id, 'amount' => 100, 'status' => 'pending']);
    }
}
