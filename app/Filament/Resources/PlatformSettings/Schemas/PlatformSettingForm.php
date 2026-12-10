<?php

namespace App\Filament\Resources\PlatformSettings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PlatformSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('key')->required()->helperText('For withdrawal threshold use minimum_withdrawal_balance. Other examples: razorpay_key, razorpay_secret, razorpay_webhook_secret, commission_account_user_id, mail_from_address, mail_smtp_host'), TextInput::make('value')->password()->revealable()->columnSpanFull(), Select::make('group')->options(['general' => 'General', 'payments' => 'Payments', 'mail' => 'Mail', 'storage' => 'Storage'])->required()->default('general'), Toggle::make('is_public')->required()->default(false),
        ]);
    }
}
