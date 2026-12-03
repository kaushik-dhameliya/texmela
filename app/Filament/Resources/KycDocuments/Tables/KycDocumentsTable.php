<?php

namespace App\Filament\Resources\KycDocuments\Tables;

use App\Models\KycDocument;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class KycDocumentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('vendor.name')->label('Vendor')->searchable()->sortable(),
                TextColumn::make('document_type')
                    ->label('Document')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pan' => 'PAN card',
                        'aadhaar' => 'Aadhaar card',
                        'gst' => 'GST certificate',
                        'bank_proof' => 'Bank proof',
                        default => ucfirst(str_replace('_', ' ', $state)),
                    })
                    ->badge(),
                TextColumn::make('document_number')->searchable(),
                TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                    'approved' => 'success',
                    'rejected' => 'danger',
                    default => 'warning',
                }),
                TextColumn::make('review_note')->limit(35),
                TextColumn::make('reviewed_at')->dateTime()->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'pending' => 'Pending',
                    'approved' => 'Approved',
                    'rejected' => 'Rejected',
                ]),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('View document')
                    ->icon('heroicon-o-eye')
                    ->modalHeading(fn (KycDocument $record): string => ($record->vendor?->name ?? 'Vendor').' · KYC document')
                    ->modalContent(fn (KycDocument $record) => view('filament.kyc-document-preview', [
                        'document' => $record,
                        'previewUrl' => route('admin.kyc.preview', $record),
                    ]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close'),
                Action::make('download')
                    ->label('Download file')
                    ->url(fn (KycDocument $record): string => route('admin.kyc.download', $record))
                    ->openUrlInNewTab(),
                EditAction::make(),
                Action::make('approve')
                    ->label('Approve')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (KycDocument $record): bool => $record->status === 'pending')
                    ->action(function (KycDocument $record): void {
                        $record->update([
                            'status' => 'approved',
                            'review_note' => null,
                            'reviewed_at' => now(),
                        ]);
                        $record->vendor?->vendorProfile?->update([
                            'kyc_status' => 'approved',
                            'review_note' => null,
                            'profile_unlocked' => false,
                            'unlock_requested_at' => null,
                        ]);
                    }),
                Action::make('reject')
                    ->label('Reject')
                    ->color('danger')
                    ->form([Textarea::make('review_note')->required()->label('Reason')])
                    ->visible(fn (KycDocument $record): bool => $record->status === 'pending')
                    ->action(function (KycDocument $record, array $data): void {
                        $record->update([
                            'status' => 'rejected',
                            'review_note' => $data['review_note'],
                            'reviewed_at' => now(),
                        ]);
                        $record->vendor?->vendorProfile?->update([
                            'kyc_status' => 'rejected',
                            'review_note' => $data['review_note'],
                            'profile_unlocked' => false,
                            'unlock_requested_at' => null,
                        ]);
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
