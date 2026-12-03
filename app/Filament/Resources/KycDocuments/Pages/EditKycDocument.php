<?php

namespace App\Filament\Resources\KycDocuments\Pages;

use App\Filament\Resources\KycDocuments\KycDocumentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKycDocument extends EditRecord
{
    protected static string $resource = KycDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
