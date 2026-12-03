<?php

namespace App\Filament\Resources\DesignFiles\Pages;

use App\Filament\Resources\DesignFiles\DesignFileResource;
use Filament\Resources\Pages\ListRecords;

class ListDesignFiles extends ListRecords
{
    protected static string $resource = DesignFileResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
