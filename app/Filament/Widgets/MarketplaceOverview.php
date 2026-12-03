<?php

namespace App\Filament\Widgets;

use App\Models\Design;
use App\Models\DesignFile;
use App\Models\KycDocument;
use App\Models\PaymentTransaction;
use App\Models\User;
use App\Models\VendorProfile;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\WithdrawalRequest;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MarketplaceOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $user = auth()->user();
        $stats = [];

        if ($user?->can('manage vendors')) {
            $stats[] = Stat::make('Vendors', User::role('vendor')->count())
                ->description(User::role('vendor')->whereHas('vendorProfile', fn ($query) => $query->where('status', 'approved'))->count().' approved')
                ->color('success');
            $stats[] = Stat::make('KYC pending', KycDocument::where('status', 'pending')->count())
                ->description('Verification queue')
                ->color('warning');
            $stats[] = Stat::make('Unlock requests', VendorProfile::whereNotNull('unlock_requested_at')->count())
                ->description('Vendor profile changes requested')
                ->color('warning');
        }

        if ($user?->can('review designs')) {
            $stats[] = Stat::make('Designs pending review', Design::where('status', 'pending_review')->count())
                ->description('Needs admin review')
                ->color('warning');
            $stats[] = Stat::make('Machine files pending', DesignFile::where('review_status', 'pending')->count())
                ->description('Individual file queue')
                ->color('warning');
        }

        if ($user?->can('manage orders')) {
            $stats[] = Stat::make('Captured sales', '₹'.number_format((float) PaymentTransaction::where('status', 'captured')->sum('amount'), 2))
                ->description(PaymentTransaction::where('status', 'captured')->count().' payments')
                ->color('success');
            $stats[] = Stat::make('Failed payments', PaymentTransaction::where('status', 'failed')->count())
                ->description('Needs payment follow-up')
                ->color('danger');
        }

        if ($user?->can('manage commissions')) {
            $stats[] = Stat::make('Admin commissions', '₹'.number_format((float) WalletTransaction::where('reference', 'like', 'commission-%')->sum('amount'), 2))
                ->description('Credited to admin wallet')
                ->color('success');
        }

        if ($user?->can('manage withdrawals')) {
            $stats[] = Stat::make('Wallet liability', '₹'.number_format((float) Wallet::whereHas('vendor', fn ($query) => $query->role('vendor'))->sum('balance'), 2))
                ->description('Vendor balances')
                ->color('info');
            $stats[] = Stat::make('Pending payouts', '₹'.number_format((float) WithdrawalRequest::whereIn('status', ['pending', 'processing'])->sum('amount'), 2))
                ->description(WithdrawalRequest::whereIn('status', ['pending', 'processing'])->count().' requests')
                ->color('danger');
        }

        return $stats;
    }
}
