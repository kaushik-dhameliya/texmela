<?php

namespace App\Filament\Resources\WithdrawalRequests\Pages;

use App\Filament\Resources\WithdrawalRequests\WithdrawalRequestResource;
use App\Models\WithdrawalRequest;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListWithdrawalRequests extends ListRecords
{
    protected static string $resource = WithdrawalRequestResource::class;

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All requests')
                ->badge(fn (): int => WithdrawalRequest::count()),
            'pending' => Tab::make('Pending')
                ->badge(fn (): int => WithdrawalRequest::whereIn('status', ['pending', 'processing'])->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->whereIn('status', ['pending', 'processing'])),
            'approved' => Tab::make('Approved')
                ->badge(fn (): int => WithdrawalRequest::where('status', 'paid')->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'paid')),
            'rejected' => Tab::make('Rejected')
                ->badge(fn (): int => WithdrawalRequest::where('status', 'rejected')->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'rejected')),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
