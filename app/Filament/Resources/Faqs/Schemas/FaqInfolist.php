<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class FaqInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('question')->columnSpanFull(),
                TextEntry::make('answer')->columnSpanFull(),
                IconEntry::make('is_active')->label('Visible on website')->boolean(),
                TextEntry::make('sort_order')->label('Display order'),
            ]);
    }
}
