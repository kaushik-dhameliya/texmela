<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ContactMessageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')->label('Name'),
                TextEntry::make('phone')->label('Contact number'),
                TextEntry::make('email')->label('Email')->placeholder('Not provided'),
                TextEntry::make('created_at')->label('Received')->dateTime(),
                TextEntry::make('message')->label('Message')->placeholder('No message provided')->columnSpanFull(),
            ]);
    }
}
