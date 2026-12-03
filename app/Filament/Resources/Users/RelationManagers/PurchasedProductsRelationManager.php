<?php

namespace App\Filament\Resources\Users\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PurchasedProductsRelationManager extends RelationManager
{
    protected static string $relationship = 'purchasedItems';

    protected static ?string $title = 'Purchased products';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('design.title')->label('Product')->searchable()->sortable(),
                TextColumn::make('order.order_number')->label('Order')->searchable(),
                TextColumn::make('order.created_at')->label('Purchased on')->dateTime()->sortable(),
                TextColumn::make('price')->money('INR')->sortable(),
                TextColumn::make('order.status')->label('Payment status')->badge(),
            ])
            ->filters([])
            ->defaultSort('order.created_at', 'desc')
            ->recordActions([])
            ->toolbarActions([]);
    }
}
