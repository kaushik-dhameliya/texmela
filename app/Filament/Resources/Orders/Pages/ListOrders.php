<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Widgets\OrderStats;
use App\Models\Order;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListOrders extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = OrderResource::class;

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All checkout records')
                ->badge(fn (): int => Order::count()),
            'checkout' => Tab::make('Checkout started')
                ->badge(fn (): int => Order::where('status', 'created')->count())
                ->badgeColor('info')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'created')),
            'paid' => Tab::make('Paid')
                ->badge(fn (): int => Order::where('status', 'paid')->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'paid')),
            'failed' => Tab::make('Failed')
                ->badge(fn (): int => Order::where('status', 'failed')->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'failed')),
            'cancelled' => Tab::make('Cancelled')
                ->badge(fn (): int => Order::where('status', 'cancelled')->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'cancelled')),
            'refunded' => Tab::make('Refunded')
                ->badge(fn (): int => Order::where('status', 'refunded')->count())
                ->badgeColor('gray')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'refunded')),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [OrderStats::class];
    }
}