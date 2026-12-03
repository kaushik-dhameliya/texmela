<?php

namespace App\Filament\Resources\Designs\Tables;

use App\Models\Design;
use App\Models\DesignFile;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DesignsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('vendor.name')->label('Vendor')->searchable()->sortable(),
            TextColumn::make('category.name')->label('Category')->searchable(),
            TextColumn::make('vendor.vendorProfile.status')->label('Vendor approval')->badge(),
            TextColumn::make('design_code')->label('Code')->searchable(),
            TextColumn::make('title')->label('Design')->searchable(),
            TextColumn::make('area')->sortable(),
            TextColumn::make('needle_count')->label('Needles'),
            TextColumn::make('price')->money('INR')->sortable(),
            ImageColumn::make('cover_image')->disk('public'),
            ImageColumn::make('gallery_images')->label('Preview images')->disk('public')->stacked()->limit(3)->toggleable(),
            TextColumn::make('status')->badge()->color(fn (string $state) => match ($state) {
                'approved' => 'success', 'rejected' => 'danger', 'pending_review' => 'warning', default => 'gray'
            }),
            TextColumn::make('review_note')->limit(35),
            TextColumn::make('approved_at')->dateTime()->sortable(),
            TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ])->filters([SelectFilter::make('status')->options(['pending_review' => 'Pending review', 'approved' => 'Approved', 'rejected' => 'Rejected', 'archived' => 'Archived'])])->recordActions([
            EditAction::make(),
            Action::make('approve')->label('Approve')->color('success')->requiresConfirmation()->visible(fn (Design $record) => $record->status === 'pending_review')->action(function (Design $record): void {
                $record->update(['status' => 'approved', 'review_note' => null, 'approved_at' => now()]);
                DesignFile::where('design_id', $record->id)->where('is_active', true)->where('review_status', 'pending')->update(['review_status' => 'approved', 'review_note' => null]);
            }),
            Action::make('reject')->label('Reject')->color('danger')->form([Textarea::make('review_note')->required()->label('Reason')])->visible(fn (Design $record) => $record->status === 'pending_review')->action(fn (Design $record, array $data) => $record->update(['status' => 'rejected', 'review_note' => $data['review_note']])),
        ])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])->defaultSort('created_at', 'desc');
    }
}
