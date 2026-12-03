<?php

namespace App\Filament\Resources\Users\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SoldProductsRelationManager extends RelationManager
{
    protected static string $relationship = 'soldItems';

    protected static ?string $title = 'Sold products';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('design.title')->label('Product')->searchable()->sortable(),
                TextColumn::make('order.order_number')->label('Order')->searchable(),
                TextColumn::make('order.buyer.name')->label('Buyer')->searchable(),
                TextColumn::make('price')->label('Sale amount')->money('INR')->sortable(),
                TextColumn::make('commission_amount')->label('Admin commission')->money('INR')->sortable(),
                TextColumn::make('vendor_amount')->label('Vendor earning')->money('INR')->sortable(),
                TextColumn::make('order.status')->label('Payment status')->badge(),
                TextColumn::make('order.created_at')->label('Sold on')->dateTime()->sortable(),
            ])
            ->filters([])
            ->defaultSort('order.created_at', 'desc')
            ->recordActions([])
            ->toolbarActions([]);
    }
}
