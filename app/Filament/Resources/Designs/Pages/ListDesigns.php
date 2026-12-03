<?php

namespace App\Filament\Resources\Designs\Pages;

use App\Filament\Resources\Designs\DesignResource;
use App\Models\Design;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListDesigns extends ListRecords
{
    protected static string $resource = DesignResource::class;

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All designs')
                ->badge(fn (): int => Design::count()),
            'pending' => Tab::make('Pending')
                ->badge(fn (): int => Design::where('status', 'pending_review')->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'pending_review')),
            'approved' => Tab::make('Approved')
                ->badge(fn (): int => Design::where('status', 'approved')->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'approved')),
            'rejected' => Tab::make('Rejected')
                ->badge(fn (): int => Design::where('status', 'rejected')->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'rejected')),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
