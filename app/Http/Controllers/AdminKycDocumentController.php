<?php

namespace App\Http\Controllers;

use App\Models\KycDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminKycDocumentController
{
    public function preview(Request $request, KycDocument $document)
    {
        $user = $request->user();
        abort_unless($user && $user->can('manage vendors'), 403);
        abort_unless(Storage::disk('private')->exists($document->file_path), 404);

        $path = Storage::disk('private')->path($document->file_path);
        $filename = 'kyc-'.$document->vendor_id.'-'.$document->document_type.'.'.pathinfo($document->file_path, PATHINFO_EXTENSION);

        return response()->file($path, [
            'Content-Type' => Storage::disk('private')->mimeType($document->file_path) ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
        ]);
    }

    public function download(Request $request, KycDocument $document)
    {
        $user = $request->user();
        abort_unless($user && $user->can('manage vendors'), 403);
        abort_unless(Storage::disk('private')->exists($document->file_path), 404);

        return Storage::disk('private')->download($document->file_path, 'kyc-'.$document->vendor_id.'-'.$document->document_type.'.'.pathinfo($document->file_path, PATHINFO_EXTENSION));
    }
}
