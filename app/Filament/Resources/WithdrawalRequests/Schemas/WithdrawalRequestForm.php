<?php

namespace App\Filament\Resources\WithdrawalRequests\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class WithdrawalRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('vendor_id')->relationship('vendor', 'name')->disabled()->dehydrated(false), TextInput::make('amount')->numeric()->prefix('₹')->disabled()->dehydrated(false), Select::make('status')->options(['pending' => 'Pending', 'processing' => 'Processing', 'paid' => 'Paid', 'rejected' => 'Rejected'])->disabled()->dehydrated(false), Textarea::make('bank_snapshot')->disabled()->dehydrated(false)->columnSpanFull(), Textarea::make('admin_note')->columnSpanFull()->helperText('Add a note before marking paid or rejected.'), DateTimePicker::make('processed_at')->disabled()->dehydrated(false),
        ]);
    }
}
