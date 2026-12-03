<?php

namespace App\Filament\Resources\VendorProfiles\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VendorProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('user_id')->relationship('user', 'name')->required(),
            TextInput::make('store_name')->required(), TextInput::make('slug')->required(), Textarea::make('bio')->columnSpanFull(), TextInput::make('phone')->tel(),
            Select::make('status')->options(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'suspended' => 'Suspended'])->required(),
            Select::make('kyc_status')->options(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'])->required(),
            TextInput::make('pan_number'), TextInput::make('gst_number'), TextInput::make('bank_account_name'), TextInput::make('bank_account_number')->password()->revealable(), TextInput::make('bank_ifsc'), TextInput::make('bank_name'),
            Textarea::make('review_note')->columnSpanFull(), DateTimePicker::make('approved_at'),
        ]);
    }
}
