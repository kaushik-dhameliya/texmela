<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Design;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class VendorDesignController
{
    private const SUPPORTED_FORMATS = ['EMB', 'DST', 'JEF', 'PES', 'DHP', 'VIP', 'PEC', 'VP3', 'XXX', 'HUS', 'SEW'];

    private const UPLOAD_FORMATS = 'dst,pes,jef,xxx,exp,vp3,sew,hus,art,emb,dhp,vip,pec,zip,rar';

    private const AREAS = ['100mm', '125mm', '150mm', '175mm', '200mm', '250mm', '300mm', '330mm', '400mm', '500mm', '600mm'];

    public function index(Request $request)
    {
        $user = $request->user();
        abort_unless($user->hasRole('vendor'), 403);

        return inertia('Vendor/Designs', ['user' => $user, 'designs' => $user->designs()->with('category')->latest()->paginate(15)->withQueryString()]);
    }

    public function create()
    {
        return inertia('Vendor/DesignCreate', ['categories' => Category::where('is_active', true)->orderBy('name')->get(), 'design' => null, 'areas' => self::AREAS, 'formats' => self::SUPPORTED_FORMATS]);
    }

    public function edit(Request $request, Design $design)
    {
        abort_unless($design->vendor_id === $request->user()->id, 403);

        return inertia('Vendor/DesignCreate', ['categories' => Category::where('is_active', true)->orderBy('name')->get(), 'design' => $design->load(['files', 'activeFileHistory']), 'areas' => self::AREAS, 'formats' => self::SUPPORTED_FORMATS]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        abort_unless($user->hasRole('vendor'), 403);
        $data = $request->validate($this->rules(true));
        if (! $request->hasFile('archive_file')) {
            return back()->withErrors(['archive_file' => 'Upload a ZIP package before submitting the design.'])->withInput();
        }
        $cover = $request->file('cover_image')->store('design-covers', 'public');
        $design = $user->designs()->create([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'design_code' => $data['design_code'],
            'slug' => Str::slug($data['title']).'-'.Str::lower(Str::random(5)),
            'area' => $data['area'],
            'needle_count' => $data['needle_count'],
            'supported_formats' => $data['supported_formats'],
            'description' => $data['details'],
            'details' => $data['details'],
            'price' => $data['price'],
            'cover_image' => $cover,
            'gallery_images' => $this->storeGalleryImages($request),
            'status' => 'pending_review',
        ]);
        $this->storeFiles($design, [], $request->file('archive_file'));
        $this->notifyAdmins($design);

        return redirect('/dashboard')->with('success', 'Design submitted for admin review.');
    }

    public function update(Request $request, Design $design)
    {
        abort_unless($design->vendor_id === $request->user()->id, 403);
        $data = $request->validate($this->rules(false, $design));
        $fileChanged = $request->hasFile('archive_file') || collect($request->file('files', []))->filter()->isNotEmpty();

        DB::transaction(function () use ($request, $design, $data, $fileChanged): void {
            $details = $data['details'] ?? $request->input('description', $design->details ?? $design->description);
            $updates = [
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'design_code' => $data['design_code'] ?? $design->design_code,
                'area' => $data['area'] ?? $design->area,
                'needle_count' => $data['needle_count'] ?? $design->needle_count,
                'supported_formats' => $data['supported_formats'] ?? $design->supported_formats,
                'description' => $details,
                'details' => $details,
                'price' => $data['price'],
                'status' => $fileChanged ? 'pending_review' : 'approved',
                'review_note' => null,
                'approved_at' => $fileChanged ? null : ($design->approved_at ?? now()),
            ];
            if ($request->hasFile('cover_image')) {
                $old = $design->cover_image;
                $updates['cover_image'] = $request->file('cover_image')->store('design-covers', 'public');
                if ($old && ! Str::startsWith($old, 'http')) {
                    Storage::disk('public')->delete($old);
                }
            }
            $gallery = $this->storeGalleryImages($request);
            if ($gallery) {
                $updates['gallery_images'] = array_values(array_merge($design->gallery_images ?? [], $gallery));
            }
            $design->update($updates);
            $this->storeFiles($design, $request->file('files', []), $request->file('archive_file'));
        });

        if ($fileChanged) {
            $this->notifyAdmins($design->fresh());
        }

        return redirect('/dashboard')->with(
            'success',
            $fileChanged
                ? 'Design updated and submitted for admin file review again.'
                : 'Design details updated successfully.',
        );
    }

    private function notifyAdmins(Design $design): void
    {
        $admins = User::all()->filter(fn (User $user): bool => $user->can('review designs'));

        if ($admins->isEmpty()) {
            return;
        }

        Notification::make()
            ->title('New design awaiting review')
            ->body($design->title.' ('.$design->design_code.') was submitted by '.$design->vendor?->name.'.')
            ->warning()
            ->sendToDatabase($admins);
    }

    private function rules(bool $creating, ?Design $design = null): array
    {
        $code = ['string', 'max:80', Rule::unique('designs', 'design_code')->ignore($design?->id)];

        return [
            'title' => ['required', 'string', 'max:180'],
            'design_code' => $creating ? array_merge(['required'], $code) : array_merge(['sometimes', 'nullable'], $code),
            'details' => $creating ? ['required', 'string', 'max:20000'] : ['sometimes', 'nullable', 'string', 'max:20000'],
            'description' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'price' => ['required', 'numeric', 'min:0'],
            'category_id' => ['required', Rule::exists('categories', 'id')->where(fn ($query) => $query->where('is_active', true))],
            'area' => $creating ? ['required', Rule::in(self::AREAS)] : ['sometimes', 'nullable', Rule::in(self::AREAS)],
            'needle_count' => $creating ? ['required', 'integer', 'between:1,12'] : ['sometimes', 'nullable', 'integer', 'between:1,12'],
            'supported_formats' => $creating ? ['required', 'array', 'min:1'] : ['sometimes', 'nullable', 'array', 'min:1'],
            'supported_formats.*' => ['string', Rule::in(self::SUPPORTED_FORMATS)],
            'cover_image' => [$creating ? 'required' : 'nullable', 'image', 'max:5120'],
            'gallery_images' => ['nullable', 'array', 'max:12'],
            'gallery_images.*' => ['image', 'max:5120'],
            'archive_file' => ['nullable', 'file', 'mimes:zip', 'max:102400'],
            'files' => ['nullable', 'array'],
            'files.*' => ['file', 'mimes:'.self::UPLOAD_FORMATS, 'max:51200'],
        ];
    }

    private function storeGalleryImages(Request $request): array
    {
        return collect($request->file('gallery_images', []))
            ->filter()
            ->map(fn ($image) => $image->store('design-gallery', 'public'))
            ->values()
            ->all();
    }

    private function storeFiles(Design $design, array $files, $archive = null): void
    {
        foreach ($files as $file) {
            $this->storeSingleFile($design, $file);
        }
        if ($archive) {
            $this->storeSingleFile($design, $archive);
        }
    }

    private function storeSingleFile(Design $design, $file): void
    {
        $format = Str::upper($file->getClientOriginalExtension());
        $design->fileHistory()->where('format', $format)->where('is_active', true)->update(['is_active' => false]);
        $design->fileHistory()->create(['format' => $format, 'original_name' => $file->getClientOriginalName(), 'file_path' => $file->store('design-files', 'private'), 'file_size' => $file->getSize(), 'is_active' => true, 'review_status' => 'pending', 'review_note' => null]);
    }
}
