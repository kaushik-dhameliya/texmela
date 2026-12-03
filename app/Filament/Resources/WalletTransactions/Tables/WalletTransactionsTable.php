<?php

namespace App\Filament\Resources\WalletTransactions\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WalletTransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('wallet.vendor.name')->label('Account')->searchable(), TextColumn::make('type')->badge(), TextColumn::make('amount')->money('INR')->sortable(), TextColumn::make('balance_after')->money('INR'), TextColumn::make('reference')->searchable(), TextColumn::make('description')->limit(40), TextColumn::make('created_at')->dateTime()->sortable(),
        ]);
    }
}
