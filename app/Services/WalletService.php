<?php

namespace App\Services;

use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class WalletService
{
    public function credit(User $vendor, float $amount, ?int $orderId = null, string $reference = '', string $description = ''): WalletTransaction
    {
        return DB::transaction(function () use ($vendor, $amount, $orderId, $reference, $description) {
            $wallet = Wallet::lockForUpdate()->firstOrCreate(['vendor_id' => $vendor->id]);
            if ($reference !== '' && ($existing = $wallet->transactions()->where('reference', $reference)->first())) {
                return $existing;
            }
            $wallet->balance = (float) $wallet->balance + $amount;
            $wallet->lifetime_earnings = (float) $wallet->lifetime_earnings + $amount;
            $wallet->save();

            return $wallet->transactions()->create(['order_id' => $orderId, 'type' => 'credit', 'amount' => $amount, 'balance_after' => $wallet->balance, 'reference' => $reference, 'description' => $description]);
        });
    }

    public function debit(User $vendor, float $amount, string $reference = '', string $description = ''): WalletTransaction
    {
        return DB::transaction(function () use ($vendor, $amount, $reference, $description) {
            $wallet = Wallet::lockForUpdate()->firstOrCreate(['vendor_id' => $vendor->id]);
            if ($reference !== '' && ($existing = $wallet->transactions()->where('reference', $reference)->first())) {
                return $existing;
            }
            if ((float) $wallet->balance < $amount) {
                abort(422, 'Insufficient wallet balance.');
            }
            $wallet->balance = (float) $wallet->balance - $amount;
            $wallet->lifetime_withdrawn = (float) $wallet->lifetime_withdrawn + $amount;
            $wallet->save();

            return $wallet->transactions()->create(['type' => 'debit', 'amount' => $amount, 'balance_after' => $wallet->balance, 'reference' => $reference, 'description' => $description]);
        });
    }

    public function refund(User $vendor, float $amount, string $reference = '', string $description = ''): WalletTransaction
    {
        return DB::transaction(function () use ($vendor, $amount, $reference, $description) {
            $wallet = Wallet::lockForUpdate()->firstOrCreate(['vendor_id' => $vendor->id]);
            if ($reference !== '' && ($existing = $wallet->transactions()->where('reference', $reference)->first())) {
                return $existing;
            }
            $wallet->balance = (float) $wallet->balance + $amount;
            $wallet->lifetime_withdrawn = max(0, (float) $wallet->lifetime_withdrawn - $amount);
            $wallet->save();

            return $wallet->transactions()->create(['type' => 'credit', 'amount' => $amount, 'balance_after' => $wallet->balance, 'reference' => $reference, 'description' => $description]);
        });
    }
}
