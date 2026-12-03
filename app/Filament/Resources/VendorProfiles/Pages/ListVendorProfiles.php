<?php

namespace App\Filament\Resources\VendorProfiles\Pages;

use App\Filament\Resources\VendorProfiles\VendorProfileResource;
use App\Models\VendorProfile;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListVendorProfiles extends ListRecords
{
    protected static string $resource = VendorProfileResource::class;

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All vendors')
                ->badge(fn (): int => VendorProfile::count()),
            'pending' => Tab::make('Pending')
                ->badge(fn (): int => VendorProfile::where('status', 'pending')->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'pending')),
            'approved' => Tab::make('Approved')
                ->badge(fn (): int => VendorProfile::where('status', 'approved')->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'approved')),
            'kyc_pending' => Tab::make('KYC pending')
                ->badge(fn (): int => VendorProfile::where('kyc_status', 'pending')->whereHas('kycDocuments')->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('kyc_status', 'pending')->whereHas('kycDocuments')),
            'unlock_requests' => Tab::make('Unlock profile requests')
                ->badge(fn (): int => VendorProfile::whereNotNull('unlock_requested_at')->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->whereNotNull('unlock_requested_at')),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
