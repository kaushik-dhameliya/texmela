<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('parent_id')
                ->label('Parent category')
                ->relationship('parent', 'name', modifyQueryUsing: fn ($query) => $query->whereNull('parent_id'))
                ->searchable()
                ->preload()
                ->helperText('Leave empty to create a main category. Select a main category to create a subcategory.'),
            TextInput::make('name')
                ->label('Category title')
                ->required()
                ->live()
                ->afterStateUpdated(function (Set $set, ?string $state): void {
                    $set('slug', Str::slug($state ?? ''));
                })
                ->maxLength(120),
            TextInput::make('slug')
                ->label('Slug')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(140)
                ->helperText('Auto-generated from the category title. You can edit it if needed.'),
            Textarea::make('description')
                ->label('Description')
                ->columnSpanFull(),
            FileUpload::make('image_path')
                ->label('Category image')
                ->image()
                ->disk('public')
                ->directory('categories')
                ->imageEditor(),
            Toggle::make('is_active')
                ->label('Show on website')
                ->required()
                ->default(true),
            TextInput::make('sort_order')
                ->label('Display order')
                ->required()
                ->numeric()
                ->default(0),
        ]);
    }
}
