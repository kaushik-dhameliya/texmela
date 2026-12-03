<?php

namespace App\Http\Controllers;

use App\Models\DesignFile;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DownloadController extends Controller
{
    public function __invoke(Request $request, DesignFile $file)
    {
        $allowed = OrderItem::query()
            ->with('order')
            ->where('design_id', $file->design_id)
            ->whereHas('order', fn ($query) => $query->where('buyer_id', $request->user()->id)->where('status', 'paid'))
            ->get()
            ->contains(function (OrderItem $item) use ($file): bool {
                $snapshot = $item->download_file_ids;
                if (is_array($snapshot) && $snapshot !== []) {
                    return in_array((int) $file->id, array_map('intval', $snapshot), true);
                }

                return $file->created_at?->lessThanOrEqualTo($item->created_at) ?? false;
            });
        abort_unless($allowed, 403);
        abort_unless(Storage::disk('private')->exists($file->file_path), 404);
        $file->design()->increment('downloads_count');

        return Storage::disk('private')->download($file->file_path, $file->design->slug.'.'.strtolower($file->format));
    }
}
