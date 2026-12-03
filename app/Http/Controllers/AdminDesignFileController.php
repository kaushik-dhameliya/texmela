<?php

namespace App\Http\Controllers;

use App\Models\DesignFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminDesignFileController
{
    public function download(Request $request, DesignFile $file)
    {
        $user = $request->user();
        abort_unless($user && $user->can('review designs'), 403);
        abort_unless(Storage::disk('private')->exists($file->file_path), 404);

        return Storage::disk('private')->download($file->file_path, $file->original_name);
    }
}
