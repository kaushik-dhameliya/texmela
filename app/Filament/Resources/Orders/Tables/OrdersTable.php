<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Design;
use App\Models\Order;
use App\Models\User;
use Filament\Actions\Action;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('order_number')->label('Order')->searchable()->copyable(),
            TextColumn::make('items.design.title')
                ->label('Product(s)')
                ->listWithLineBreaks()
                ->bulleted()
                ->limitList(3)
                ->url(fn (Order $record): ?string => $record->items->first()?->design_id
                    ? OrderResource::getUrl('index').'?filters[product][design_id]='.$record->items->first()->design_id
                    : null)
                ->tooltip(fn (Order $record): string => $record->items->pluck('design.title')->filter()->implode(', ')),
            TextColumn::make('buyer.name')
                ->label('Buyer')
                ->searchable()
                ->url(fn (Order $record): ?string => $record->buyer_id
                    ? OrderResource::getUrl('index').'?filters[buyer][buyer_id]='.$record->buyer_id
                    : null),
            TextColumn::make('items.vendor.name')
                ->label('Vendor(s)')
                ->listWithLineBreaks()
                ->bulleted()
                ->limitList(3)
                ->url(fn (Order $record): ?string => $record->items->first()?->vendor_id
                    ? OrderResource::getUrl('index').'?filters[vendor][vendor_id]='.$record->items->first()->vendor_id
                    : null),
            TextColumn::make('total')->label('Sale total')->money('INR')->sortable(),
            TextColumn::make('admin_commission')
                ->label('Admin commission')
                ->money('INR')
                ->state(fn (Order $record): float => (float) $record->items->sum('commission_amount')),
            TextColumn::make('vendor_earning')
                ->label('Vendor earning')
                ->money('INR')
                ->state(fn (Order $record): float => (float) $record->items->sum('vendor_amount')),
            TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'paid' => 'success',
                    'failed' => 'danger',
                    'cancelled' => 'warning',
                    'refunded' => 'gray',
                    default => 'info',
                })
                ->sortable(),
            TextColumn::make('payment_status')
                ->label('Payment status')
                ->badge()
                ->state(fn (Order $record): string => $record->payments->sortByDesc('id')->first()?->status ?? 'not started')
                ->color(fn (string $state): string => match ($state) {
                    'captured' => 'success',
                    'failed' => 'danger',
                    'cancelled' => 'warning',
                    'refunded' => 'gray',
                    default => 'info',
                }),
            TextColumn::make('checkout_event')
                ->label('Attempt / result')
                ->state(function (Order $record): string {
                    $payment = $record->payments->sortByDesc('id')->first();
                    return (string) (data_get($payment?->payload, 'event') ?: ucfirst($record->status));
                })
                ->limit(28)
                ->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('created_at')->dateTime()->sortable(),
        ])->filters([
            SelectFilter::make('status')
                ->label('Checkout status')
                ->options([
                    'created' => 'Checkout started',
                    'paid' => 'Paid',
                    'failed' => 'Failed',
                    'cancelled' => 'Cancelled',
                    'refunded' => 'Refunded',
                ]),
            Filter::make('product')
                ->label('Product')
                ->form([
                    Select::make('design_id')
                        ->label('Product')
                        ->options(fn (): array => Design::query()->orderBy('title')->pluck('title', 'id')->all())
                        ->searchable(),
                ])
                ->query(fn (Builder $query, array $data): Builder => $query->when(
                    $data['design_id'] ?? null,
                    fn (Builder $query, $id): Builder => $query->whereHas('items', fn (Builder $items): Builder => $items->where('design_id', $id)),
                )),
            Filter::make('buyer')
                ->label('Buyer')
                ->form([
                    Select::make('buyer_id')
                        ->label('Buyer')
                        ->options(fn (): array => User::query()->whereHas('orders')->orderBy('name')->pluck('name', 'id')->all())
                        ->searchable(),
                ])
                ->query(fn (Builder $query, array $data): Builder => $query->when(
                    $data['buyer_id'] ?? null,
                    fn (Builder $query, $id): Builder => $query->where('buyer_id', $id),
                )),
            Filter::make('vendor')
                ->label('Vendor')
                ->form([
                    Select::make('vendor_id')
                        ->label('Vendor')
                        ->options(fn (): array => User::query()->whereHas('vendorProfile')->orderBy('name')->pluck('name', 'id')->all())
                        ->searchable(),
                ])
                ->query(fn (Builder $query, array $data): Builder => $query->when(
                    $data['vendor_id'] ?? null,
                    fn (Builder $query, $id): Builder => $query->whereHas('items', fn (Builder $items): Builder => $items->where('vendor_id', $id)),
                )),
            Filter::make('date_range')
                ->label('Sale date range')
                ->form([
                    Radio::make('preset')
                        ->label('Period')
                        ->options([
                            'all' => 'All dates',
                            'today' => 'Today',
                            'yesterday' => 'Yesterday',
                            'this_week' => 'This week (Sun - Today)',
                            'last_7_days' => 'Last 7 days',
                            'last_week' => 'Last week (Sun - Sat)',
                            'last_28_days' => 'Last 28 days',
                            'last_30_days' => 'Last 30 days',
                            'this_month' => 'This month',
                            'last_month' => 'Last month',
                            'last_90_days' => 'Last 90 days',
                            'quarter_to_date' => 'Quarter to date',
                            'this_year' => 'This year (Jan - Today)',
                            'custom' => 'Custom',
                        ])
                        ->default('all')
                        ->columns(1)
                        ->live(),
                    Grid::make(2)
                        ->schema([
                            DatePicker::make('from')
                                ->label('Start date')
                                ->native(false)
                                ->displayFormat('M d, Y'),
                            DatePicker::make('until')
                                ->label('End date')
                                ->native(false)
                                ->displayFormat('M d, Y'),
                        ])
                        ->visible(fn ($get): bool => $get('preset') === 'custom'),
                ])
                ->query(function (Builder $query, array $data): Builder {
                    $today = Carbon::today();
                    $preset = $data['preset'] ?? 'all';
                    $from = $data['from'] ?? null;
                    $until = $data['until'] ?? null;

                    if ($preset !== 'custom') {
                        [$from, $until] = match ($preset) {
                            'today' => [$today, $today],
                            'yesterday' => [$today->copy()->subDay(), $today->copy()->subDay()],
                            'this_week' => [$today->copy()->startOfWeek(Carbon::SUNDAY), $today],
                            'last_7_days' => [$today->copy()->subDays(6), $today],
                            'last_week' => [$today->copy()->startOfWeek(Carbon::SUNDAY)->subWeek(), $today->copy()->startOfWeek(Carbon::SUNDAY)->subDay()],
                            'last_28_days' => [$today->copy()->subDays(27), $today],
                            'last_30_days' => [$today->copy()->subDays(29), $today],
                            'this_month' => [$today->copy()->startOfMonth(), $today],
                            'last_month' => [$today->copy()->subMonthNoOverflow()->startOfMonth(), $today->copy()->subMonthNoOverflow()->endOfMonth()],
                            'last_90_days' => [$today->copy()->subDays(89), $today],
                            'quarter_to_date' => [$today->copy()->firstOfQuarter(), $today],
                            'this_year' => [$today->copy()->startOfYear(), $today],
                            default => [null, null],
                        };
                    }

                    return $query
                        ->when($from, fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date))
                        ->when($until, fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date));
                })
                ->indicateUsing(function (array $data): ?string {
                    if (($data['preset'] ?? 'all') === 'all') {
                        return null;
                    }

                    if (($data['preset'] ?? null) === 'custom') {
                        return ($data['from'] ?? 'Start').' → '.($data['until'] ?? 'Today');
                    }

                    return ucfirst(str_replace('_', ' ', $data['preset'] ?? ''));
                }),
        ], FiltersLayout::Modal)
            ->deferFilters(false)
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                Action::make('details')
                    ->label('Details')
                    ->icon('heroicon-o-eye')
                    ->modalHeading(fn (Order $record): string => $record->order_number.' · checkout details')
                    ->modalWidth('5xl')
                    ->modalContent(fn (Order $record) => view('filament.order-details', [
                        'order' => $record->loadMissing(['buyer', 'items.design', 'items.vendor', 'payments']),
                    ]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close'),
            ]);
    }
}
