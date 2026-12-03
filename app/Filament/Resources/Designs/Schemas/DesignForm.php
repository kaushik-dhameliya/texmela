<?php

namespace App\Filament\Resources\Designs\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DesignForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('vendor_id')->relationship('vendor', 'name')->searchable()->preload()->required(),
            Select::make('category_id')->relationship('category', 'name')->searchable()->preload()->required(),
            TextInput::make('title')->label('Design name')->required(),
            TextInput::make('design_code')->label('Design code')->unique(ignoreRecord: true),
            Select::make('area')->options(array_combine(['100mm', '125mm', '150mm', '175mm', '200mm', '250mm', '300mm', '330mm', '400mm', '500mm', '600mm'], ['100mm', '125mm', '150mm', '175mm', '200mm', '250mm', '300mm', '330mm', '400mm', '500mm', '600mm']))->required(),
            Select::make('needle_count')->label('Needle / colour count')->options(array_combine(range(1, 12), range(1, 12)))->required(),
            Select::make('supported_formats')->label('Design formats')->multiple()->options(array_combine(['EMB', 'DST', 'JEF', 'PES', 'DHP', 'VIP', 'PEC', 'VP3', 'XXX', 'HUS', 'SEW'], ['EMB', 'DST', 'JEF', 'PES', 'DHP', 'VIP', 'PEC', 'VP3', 'XXX', 'HUS', 'SEW']))->required(),
            Textarea::make('description')->label('Short description')->columnSpanFull(),
            Textarea::make('details')->label('Design details')->rows(8)->columnSpanFull(),
            TextInput::make('price')->required()->numeric()->minValue(0)->prefix('₹'),
            TextInput::make('compare_at_price')->numeric()->minValue(0)->prefix('₹'),
            FileUpload::make('cover_image')->image()->disk('public')->required(),
            FileUpload::make('gallery_images')->label('Preview gallery')->multiple()->image()->disk('public')->directory('design-gallery'),
            Select::make('status')->options(['draft' => 'Draft', 'pending_review' => 'Pending review', 'approved' => 'Approved', 'rejected' => 'Rejected', 'archived' => 'Archived'])->required()->default('draft'),
            Textarea::make('review_note')->columnSpanFull(),
            TextInput::make('downloads_count')->required()->numeric()->default(0),
            TextInput::make('views_count')->required()->numeric()->default(0),
            DateTimePicker::make('approved_at'),
        ]);
    }
}
