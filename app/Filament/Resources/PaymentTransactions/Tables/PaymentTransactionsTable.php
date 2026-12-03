<?php

namespace App\Filament\Resources\PaymentTransactions\Tables;

use App\Models\PaymentTransaction;
use App\Services\PaymentRefundService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PaymentTransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('order.order_number')->label('Order')->searchable(),
            TextColumn::make('user.name')->label('Buyer')->searchable(),
            TextColumn::make('gateway')->badge(),
            TextColumn::make('amount')->money('INR')->sortable(),
            TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'captured' => 'success',
                    'failed' => 'danger',
                    'cancelled' => 'warning',
                    'refunded' => 'gray',
                    default => 'info',
                }),
            TextColumn::make('order.status')->label('Order status')->badge(),
            TextColumn::make('attempt_result')
                ->label('Attempt / result')
                ->state(fn (PaymentTransaction $record): string => (string) (data_get($record->payload, 'event') ?: Str::headline($record->status)))
                ->limit(32)
                ->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('gateway_payment_id')->searchable(),
            TextColumn::make('created_at')->dateTime()->sortable(),
        ])->filters([
            SelectFilter::make('status')->options(['created' => 'Created', 'authorized' => 'Authorized', 'captured' => 'Captured', 'failed' => 'Failed', 'cancelled' => 'Cancelled', 'refunded' => 'Refunded']),
        ])->recordActions([
            Action::make('details')
                ->label('Details')
                ->icon('heroicon-o-eye')
                ->modalHeading(fn (PaymentTransaction $record): string => ($record->order?->order_number ?? 'Payment').' · payment details')
                ->modalWidth('5xl')
                ->modalContent(fn (PaymentTransaction $record) => view('filament.order-details', [
                    'order' => $record->order?->loadMissing(['buyer', 'items.design', 'items.vendor', 'payments']),
                    'selectedPayment' => $record,
                ]))
                ->modalSubmitAction(false)
                ->modalCancelActionLabel('Close'),
            Action::make('refund')
                ->label('Refund payment')
                ->color('danger')
                ->requiresConfirmation()
                ->visible(fn (PaymentTransaction $record): bool => $record->status === 'captured')
                ->form([Textarea::make('reason')->label('Refund reason')->required()->maxLength(1000)])
                ->action(function (PaymentTransaction $record, array $data): void {
                    app(PaymentRefundService::class)->refund($record, $data['reason']);
                }),
        ]);
    }
}
