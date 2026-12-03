<?php

namespace App\Filament\Resources\DesignFiles\Tables;

use App\Models\DesignFile;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DesignFilesTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('design.title')->label('Design')->searchable()->sortable(),
            TextColumn::make('design.vendor.name')->label('Vendor')->searchable(),
            TextColumn::make('format')->badge()->searchable(),
            TextColumn::make('original_name')->searchable(),
            TextColumn::make('review_status')->label('Review')->badge()->color(fn (string $state) => match ($state) {
                'approved' => 'success', 'rejected' => 'danger', default => 'warning'
            }),
            TextColumn::make('review_note')->label('Note')->limit(35),
            TextColumn::make('file_size')->label('Size')->formatStateUsing(fn ($state) => $state ? number_format(((int) $state) / 1024, 1).' KB' : '—'),
            IconColumn::make('is_active')->label('Active version')->boolean(),
            TextColumn::make('created_at')->dateTime()->sortable(),
        ])->filters([SelectFilter::make('review_status')->options(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'])])->recordActions([
            Action::make('download')->label('Download')->url(fn ($record) => route('admin.design-files.download', $record))->openUrlInNewTab(),
            Action::make('approve')->label('Approve file')->color('success')->requiresConfirmation()->visible(fn (DesignFile $record) => $record->review_status !== 'approved')->action(fn (DesignFile $record) => $record->update(['review_status' => 'approved', 'review_note' => null])),
            Action::make('reject')->label('Reject file')->color('danger')->form([Textarea::make('review_note')->required()->label('Reason')])->visible(fn (DesignFile $record) => $record->review_status !== 'rejected')->action(function (DesignFile $record, array $data): void {
                $record->update(['review_status' => 'rejected', 'review_note' => $data['review_note']]);
                if ($record->is_active) {
                    $record->design?->update(['status' => 'pending_review', 'review_note' => 'An active file requires review.']);
                }
            }),
        ])->toolbarActions([])->defaultSort('created_at', 'desc');
    }
}
