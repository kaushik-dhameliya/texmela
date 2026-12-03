<?php

namespace App\Filament\Resources\WithdrawalRequests\Tables;

use App\Models\WithdrawalRequest;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class WithdrawalRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('vendor.name')->label('Vendor')->searchable(), TextColumn::make('amount')->money('INR')->sortable(), TextColumn::make('status')->badge()->color(fn (string $state) => match ($state) {
                'paid' => 'success','rejected' => 'danger','processing' => 'warning',default => 'gray'
            }), TextColumn::make('processed_at')->dateTime()->sortable(), TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ])->filters([SelectFilter::make('status')->options(['pending' => 'Pending', 'processing' => 'Processing', 'paid' => 'Paid', 'rejected' => 'Rejected'])])->recordActions([
            EditAction::make(),
            Action::make('markProcessing')->label('Mark processing')->color('warning')->requiresConfirmation()->visible(fn (WithdrawalRequest $record) => $record->status === 'pending')->action(fn (WithdrawalRequest $record) => $record->update(['status' => 'processing'])),
            Action::make('markPaid')->label('Mark paid')->color('success')->form([Textarea::make('admin_note')->label('Payout note')->maxLength(1000)])->requiresConfirmation()->visible(fn (WithdrawalRequest $record) => $record->status === 'pending' || $record->status === 'processing')->action(fn (WithdrawalRequest $record, array $data) => $record->update(['status' => 'paid', 'admin_note' => $data['admin_note'] ?? null, 'processed_at' => now()])),
            Action::make('reject')->color('danger')->form([Textarea::make('admin_note')->label('Reason')->required()->maxLength(1000)])->requiresConfirmation()->visible(fn (WithdrawalRequest $record) => $record->status === 'pending' || $record->status === 'processing')->action(fn (WithdrawalRequest $record, array $data) => $record->update(['status' => 'rejected', 'admin_note' => $data['admin_note'], 'processed_at' => now()])),
        ]);
    }
}
