<?php

namespace App\Filament\Resources\PaymentWebhookEvents\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PaymentWebhookEventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([TextInput::make('event_id')->disabled(), TextInput::make('event')->disabled(), Toggle::make('signature_verified')->disabled(), DateTimePicker::make('processed_at')->disabled(), Textarea::make('payload')->disabled()->formatStateUsing(fn ($state) => is_array($state) ? json_encode($state, JSON_PRETTY_PRINT) : $state)->columnSpanFull()]);
    }
}
