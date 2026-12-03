<?php

namespace App\Filament\Resources\KycDocuments\Schemas;

use App\Models\KycDocument;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class KycDocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('vendor_id')->relationship('vendor', 'name')->searchable()->preload()->required(),
            Select::make('document_type')->options(['pan' => 'PAN card', 'aadhaar' => 'Aadhaar card', 'gst' => 'GST certificate', 'bank_proof' => 'Bank proof'])->required(),
            TextInput::make('document_number')->required(),
            TextInput::make('file_path')->disabled()->dehydrated(false),
            Placeholder::make('document_preview')
                ->label('Document preview')
                ->content(function (?KycDocument $record): HtmlString {
                    if (! $record?->file_path) {
                        return new HtmlString('<div class="text-sm text-gray-500">No document uploaded.</div>');
                    }

                    $url = e(route('admin.kyc.preview', $record));
                    $extension = strtolower(pathinfo($record->file_path, PATHINFO_EXTENSION));

                    if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
                        return new HtmlString('<img src="'.$url.'" alt="KYC document" style="max-width:100%;max-height:620px;border-radius:12px;border:1px solid #e5e7eb;object-fit:contain;">');
                    }

                    if ($extension === 'pdf') {
                        return new HtmlString('<iframe src="'.$url.'" title="KYC document preview" style="width:100%;height:620px;border:1px solid #e5e7eb;border-radius:12px;background:#fff;"></iframe>');
                    }

                    return new HtmlString('<a href="'.$url.'" target="_blank" class="fi-link">Open document preview</a>');
                })
                ->columnSpanFull(),
            Select::make('status')->options(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'])->required()->default('pending'),
            Textarea::make('review_note')->columnSpanFull(),
            DateTimePicker::make('reviewed_at'),
        ]);
    }
}
