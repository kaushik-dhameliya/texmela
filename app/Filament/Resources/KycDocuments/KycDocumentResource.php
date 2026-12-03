<?php

namespace App\Filament\Resources\KycDocuments;

use App\Filament\Concerns\HasResourcePermission;
use App\Filament\Resources\KycDocuments\Pages\CreateKycDocument;
use App\Filament\Resources\KycDocuments\Pages\EditKycDocument;
use App\Filament\Resources\KycDocuments\Pages\ListKycDocuments;
use App\Filament\Resources\KycDocuments\Pages\ViewKycDocument;
use App\Filament\Resources\KycDocuments\Schemas\KycDocumentForm;
use App\Filament\Resources\KycDocuments\Tables\KycDocumentsTable;
use App\Models\KycDocument;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KycDocumentResource extends Resource
{
    use HasResourcePermission;

    protected static string $permission = 'manage vendors';

    protected static ?string $model = KycDocument::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static \UnitEnum|string|null $navigationGroup = 'Vendor management';

    protected static ?int $navigationSort = 10;

    public static function form(Schema $schema): Schema
    {
        return KycDocumentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KycDocumentsTable::configure($table);
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) KycDocument::where('status', 'pending')->count();
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKycDocuments::route('/'),
            'create' => CreateKycDocument::route('/create'),
            'view' => ViewKycDocument::route('/{record}'),
            'edit' => EditKycDocument::route('/{record}/edit'),
        ];
    }
}
