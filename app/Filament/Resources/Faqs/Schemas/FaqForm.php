<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('question')->required()->maxLength(255)->columnSpanFull(),
                Textarea::make('answer')->required()->rows(8)->maxLength(5000)->columnSpanFull(),
                Toggle::make('is_active')->label('Visible on website')->required()->default(true),
                TextInput::make('sort_order')->label('Display order')->numeric()->integer()->minValue(0)->default(0)->helperText('Lower numbers appear first.'),
            ]);
    }
}
