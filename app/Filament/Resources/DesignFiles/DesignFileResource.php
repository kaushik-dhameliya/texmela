<?php

namespace App\Filament\Resources\DesignFiles;

use App\Filament\Concerns\HasResourcePermission;
use App\Filament\Resources\DesignFiles\Pages\ListDesignFiles;
use App\Filament\Resources\DesignFiles\Schemas\DesignFileForm;
use App\Filament\Resources\DesignFiles\Tables\DesignFilesTable;
use App\Models\DesignFile;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DesignFileResource extends Resource
{
    use HasResourcePermission;

    protected static string $permission = 'review designs';

    protected static ?string $model = DesignFile::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentArrowDown;

    protected static \UnitEnum|string|null $navigationGroup = 'Marketplace';

    protected static ?int $navigationSort = 30;

    protected static ?string $navigationLabel = 'Design files';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function getModelLabel(): string
    {
        return 'design file';
    }

    public static function form(Schema $schema): Schema
    {
        return DesignFileForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DesignFilesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return ['index' => ListDesignFiles::route('/')];
    }
}
