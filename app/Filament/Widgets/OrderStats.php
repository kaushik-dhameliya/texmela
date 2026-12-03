<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\Pages\ListOrders;
use Filament\Widgets\Concerns\InteractsWithPageTable;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrderStats extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    use InteractsWithPageTable;

    public array $tableColumnSearches = [];

    protected function getTablePage(): string
    {
        return ListOrders::class;
    }

    protected function getStats(): array
    {
        $orders = $this->getPageTableQuery()->with('items')->get();
        $paidOrders = $orders->where('status', 'paid');
        $sales = (float) $paidOrders->sum('total');
        $adminCommission = (float) $paidOrders->flatMap->items->sum('commission_amount');
        $vendorEarning = (float) $paidOrders->flatMap->items->sum('vendor_amount');

        return [
            Stat::make('Captured sales', '₹'.number_format($sales, 2))
                ->description($paidOrders->count().' paid orders')
                ->color('success'),
            Stat::make('Orders', $orders->count())
                ->description($paidOrders->count().' paid')
                ->color('info'),
            Stat::make('Admin commission', '₹'.number_format($adminCommission, 2))
                ->description('From filtered paid sales')
                ->color('warning'),
            Stat::make('Vendor earning', '₹'.number_format($vendorEarning, 2))
                ->description('Payable to vendors')
                ->color('primary'),
        ];
    }
}
