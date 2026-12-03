<?php

namespace App\Filament\Resources\Roles\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RolesTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Role')->searchable()->sortable(),
            TextColumn::make('permissions.name')->label('Permissions')->badge()->separator(', '),
            TextColumn::make('users_count')->counts('users')->label('Users')->sortable(),
            TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ])->filters([])->recordActions([EditAction::make()])->toolbarActions([]);
    }
}
