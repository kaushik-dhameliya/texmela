<?php

namespace App\Filament\Resources\Users\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UploadedProductsRelationManager extends RelationManager
{
    protected static string $relationship = 'designs';

    protected static ?string $title = 'Uploaded products';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Product')->searchable()->sortable(),
                TextColumn::make('design_code')->label('Design code')->searchable(),
                TextColumn::make('category.name')->label('Category')->searchable(),
                TextColumn::make('price')->money('INR')->sortable(),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([])
            ->defaultSort('created_at', 'desc')
            ->recordActions([])
            ->toolbarActions([]);
    }
}
