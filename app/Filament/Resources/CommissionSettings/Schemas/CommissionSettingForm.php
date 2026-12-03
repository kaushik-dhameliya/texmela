<?php

namespace App\Filament\Resources\CommissionSettings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CommissionSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required(), TextInput::make('rate')->required()->numeric()->minValue(0)->maxValue(fn ($get) => $get('type') === 'percentage' ? 100 : 999.99)->default(10), Select::make('type')->options(['percentage' => 'Percentage', 'flat' => 'Flat INR'])->required()->default('percentage'), Select::make('category_id')->relationship('category', 'name')->searchable()->preload(), Toggle::make('is_active')->required()->default(true),
        ]);
    }
}
