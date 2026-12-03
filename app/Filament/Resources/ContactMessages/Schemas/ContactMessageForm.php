<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required()->maxLength(120),
                TextInput::make('phone')->required()->maxLength(40),
                TextInput::make('email')->email()->maxLength(180),
                Textarea::make('message')->rows(7)->maxLength(5000)->columnSpanFull(),
            ]);
    }
}
