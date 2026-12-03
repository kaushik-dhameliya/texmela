<?php

namespace App\Filament\Resources\DesignFiles\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DesignFileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('design.title')->disabled(),
            TextInput::make('format')->disabled(),
            TextInput::make('original_name')->disabled(),
            TextInput::make('file_path')->disabled(),
            TextInput::make('file_size')->disabled(),
            TextInput::make('review_status')->disabled(),
            Textarea::make('review_note')->disabled()->columnSpanFull(),
            Toggle::make('is_active')->disabled(),
            DateTimePicker::make('created_at')->disabled(),
        ]);
    }
}
