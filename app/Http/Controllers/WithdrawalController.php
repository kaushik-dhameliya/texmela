<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\MarketplaceSettings;
use App\Services\WalletService;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class WithdrawalController
{
    public function index(Request $request)
    {
        $user = $request->user();
        abort_unless($user->hasRole('vendor'), 403);

        return Inertia::render('Vendor/WithdrawalHistory', [
            'wallet' => $user->wallet,
            'profile' => $user->vendorProfile,
            'approvedBankDetails' => $user->vendorProfile?->kyc_status === 'approved'
                ? $user->vendorProfile->only(['bank_account_name', 'bank_account_number', 'bank_ifsc', 'bank_name'])
                : null,
            'withdrawals' => $user->withdrawalRequests()->latest()->paginate(15)->withQueryString(),
            'transactions' => $user->wallet?->transactions()->latest()->paginate(15, ['*'], 'transactions_page')->withQueryString() ?? collect(),
        ]);
    }

    public function create(Request $request, MarketplaceSettings $settings)
    {
        $user = $request->user();
        abort_unless($user->hasRole('vendor'), 403);

        return Inertia::render('Vendor/WithdrawalCreate', [
            'wallet' => $user->wallet,
            'profile' => $user->vendorProfile,
            'approvedBankDetails' => $user->vendorProfile?->kyc_status === 'approved'
                ? $user->vendorProfile->only(['bank_account_name', 'bank_account_number', 'bank_ifsc', 'bank_name'])
                : null,
            'minimumWithdrawalBalance' => $settings->minimumWithdrawalBalance(),
        ]);
    }

    public function store(Request $request, WalletService $wallets, MarketplaceSettings $settings)
    {
        $user = $request->user();
        abort_unless($user->hasRole('vendor'), 403);
        $data = $request->validate(['amount' => 'required|numeric|min:100']);
        $profile = $user->vendorProfile;
        if ($profile?->status !== 'approved') {
            throw ValidationException::withMessages(['message' => 'Your vendor profile must be approved before requesting a payout.']);
        }
        if ($profile->kyc_status !== 'approved') {
            throw ValidationException::withMessages(['message' => 'KYC must be approved before requesting a payout.']);
        }
        foreach (['bank_account_name', 'bank_account_number', 'bank_ifsc', 'bank_name'] as $field) {
            if (blank($profile->{$field})) {
                throw ValidationException::withMessages(['message' => 'Complete and verify your bank details before requesting a payout.']);
            }
        }
        $amount = (float) $data['amount'];
        $balance = (float) ($user->wallet?->balance ?? 0);
        $minimumWithdrawalBalance = $settings->minimumWithdrawalBalance();
        if ($balance < $minimumWithdrawalBalance) {
            throw ValidationException::withMessages([
                'message' => 'Withdrawal is available after your wallet reaches ₹'.number_format($minimumWithdrawalBalance, 2).'.',
            ]);
        }
        if ($amount > $balance) {
            throw ValidationException::withMessages(['amount' => 'Withdrawal amount cannot exceed your available wallet balance.']);
        }
        DB::transaction(function () use ($user, $amount, $wallets) {
            $record = $user->withdrawalRequests()->create([
                'amount' => $amount,
                'status' => 'pending',
                'bank_snapshot' => json_encode($user->vendorProfile->only(['bank_account_name', 'bank_account_number', 'bank_ifsc', 'bank_name'])),
            ]);
            $wallets->debit($user, $amount, 'withdrawal-'.$record->id, 'Amount reserved for manual payout.');
        });

        $admins = User::all()->filter(fn (User $admin): bool => $admin->can('manage withdrawals'));
        if ($admins->isNotEmpty()) {
            Notification::make()
                ->title('New withdrawal request')
                ->body($user->name.' requested a payout of ₹'.number_format($amount, 2).'.')
                ->warning()
                ->sendToDatabase($admins);
        }

        return redirect('/dashboard')->with('success', 'Withdrawal request submitted for admin processing.');
    }
}
