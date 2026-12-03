<?php

namespace App\Filament\Resources\VendorProfiles\Tables;

use App\Filament\Resources\Users\UserResource;
use App\Models\VendorProfile;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VendorProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Vendor')
                    ->searchable()
                    ->url(fn (VendorProfile $record): string => UserResource::getUrl('view', ['record' => $record->user_id])),
                TextColumn::make('store_name')->searchable(),
                TextColumn::make('status')->badge()->color(fn (string $state) => match ($state) {
                    'approved' => 'success',
                    'rejected' => 'danger',
                    'suspended' => 'gray',
                    default => 'warning',
                }),
                TextColumn::make('kyc_status')->label('KYC')->badge()->color(fn (string $state) => match ($state) {
                    'approved' => 'success',
                    'rejected' => 'danger',
                    default => 'warning',
                }),
                TextColumn::make('phone')->searchable(),
                TextColumn::make('unlock_requested_at')
                    ->label('Unlock request')
                    ->dateTime()
                    ->placeholder('—')
                    ->color('warning')
                    ->sortable(),
                TextColumn::make('approved_at')->dateTime()->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                Action::make('view_profile')
                    ->label('View profile')
                    ->url(fn (VendorProfile $record): string => UserResource::getUrl('view', ['record' => $record->user_id])),
                EditAction::make(),
                Action::make('approve_kyc')
                    ->label('Approve KYC')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (VendorProfile $record): bool => $record->kyc_status === 'pending')
                    ->action(function (VendorProfile $record): void {
                        $record->update([
                            'kyc_status' => 'approved',
                            'review_note' => null,
                        ]);
                        foreach ($record->kycDocuments()->where('status', 'pending')->get() as $document) {
                            $document->update([
                                'status' => 'approved',
                                'review_note' => null,
                                'reviewed_at' => now(),
                            ]);
                        }
                    }),
                Action::make('reject_kyc')
                    ->label('Reject KYC')
                    ->color('danger')
                    ->form([Textarea::make('review_note')->required()->label('Reason')])
                    ->visible(fn (VendorProfile $record): bool => $record->kyc_status === 'pending')
                    ->action(function (VendorProfile $record, array $data): void {
                        $record->update([
                            'kyc_status' => 'rejected',
                            'review_note' => $data['review_note'],
                        ]);
                        foreach ($record->kycDocuments()->where('status', 'pending')->get() as $document) {
                            $document->update([
                                'status' => 'rejected',
                                'review_note' => $data['review_note'],
                                'reviewed_at' => now(),
                            ]);
                        }
                    }),
                Action::make('unlock_profile')
                    ->label('Unlock profile')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->visible(fn (VendorProfile $record): bool => $record->kyc_status === 'approved' && ! $record->profile_unlocked)
                    ->action(fn (VendorProfile $record) => $record->update([
                        'profile_unlocked' => true,
                        'unlock_requested_at' => null,
                    ])),
                Action::make('approve')
                    ->label('Approve vendor')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (VendorProfile $record): bool => in_array($record->status, ['pending', 'rejected'], true))
                    ->action(fn (VendorProfile $record) => $record->update(['status' => 'approved', 'review_note' => null])),
                Action::make('reject')
                    ->label('Reject vendor')
                    ->color('danger')
                    ->form([Textarea::make('review_note')->required()->label('Reason')])
                    ->visible(fn (VendorProfile $record): bool => $record->status === 'pending')
                    ->action(fn (VendorProfile $record, array $data) => $record->update(['status' => 'rejected', 'review_note' => $data['review_note']])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
