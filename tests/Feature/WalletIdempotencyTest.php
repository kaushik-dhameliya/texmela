<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wallet;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WalletIdempotencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_repeated_references_change_balance_only_once(): void
    {
        $vendor = User::factory()->create();
        Wallet::create(['vendor_id' => $vendor->id, 'balance' => 0, 'lifetime_earnings' => 0]);
        $wallets = app(WalletService::class);

        $wallets->credit($vendor, 50, null, 'sale-1', 'Sale');
        $wallets->credit($vendor, 50, null, 'sale-1', 'Sale retry');
        $wallets->debit($vendor, 20, 'withdrawal-1', 'Payout');
        $wallets->debit($vendor, 20, 'withdrawal-1', 'Payout retry');
        $wallets->refund($vendor, 20, 'withdrawal-1-reversal', 'Rejected payout');
        $wallets->refund($vendor, 20, 'withdrawal-1-reversal', 'Rejected payout retry');

        $this->assertSame(50.0, (float) $vendor->fresh()->wallet->balance);
        $this->assertDatabaseCount('wallet_transactions', 3);
    }
}
