<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Design;
use App\Models\VendorProfile;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class CatalogController
{
    private const AREAS = ['100mm', '125mm', '150mm', '175mm', '200mm', '250mm', '300mm', '330mm', '400mm', '500mm', '600mm'];

    private const FORMATS = ['EMB', 'DST', 'JEF', 'PES', 'DHP', 'VIP', 'PEC', 'VP3', 'XXX', 'HUS', 'SEW'];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:140|exists:categories,slug',
            'needle_count' => 'nullable|integer|between:1,12',
            'area' => ['nullable', Rule::in(self::AREAS)],
            'format' => ['nullable', Rule::in(self::FORMATS)],
        ]);

        $query = Design::with(['vendor.vendorProfile', 'category'])
            ->where('status', 'approved')
            ->whereHas('files')
            ->whereHas('category', fn ($category) => $category->where('is_active', true))
            ->whereHas('vendor.vendorProfile', fn ($profile) => $profile->where('status', 'approved'));

        if (! empty($filters['q'])) {
            $query->where(function ($q) use ($filters) {
                $term = $filters['q'];
                $q->where('title', 'like', '%'.$term.'%')->orWhere('description', 'like', '%'.$term.'%');
            });
        }

        $selectedCategory = null;

        if (! empty($filters['category'])) {
            $selectedCategory = Category::with('children')
                ->where('is_active', true)
                ->where('slug', $filters['category'])
                ->first();
            $categoryIds = $selectedCategory
                ? collect([$selectedCategory->id])->merge($selectedCategory->children->where('is_active', true)->pluck('id'))
                : collect([-1]);
            $query->whereIn('category_id', $categoryIds);
        }

        if (! empty($filters['needle_count'])) {
            $query->where('needle_count', $filters['needle_count']);
        }
        if (! empty($filters['area'])) {
            $query->where('area', $filters['area']);
        }
        if (! empty($filters['format'])) {
            $query->whereJsonContains('supported_formats', $filters['format']);
        }

        $response = Inertia::render('Catalog', [
            'designs' => $query->latest()->paginate(12)->withQueryString(),
            'categories' => Category::whereNull('parent_id')
                ->where('is_active', true)
                ->with([
                    'children' => fn ($child) => $child
                        ->where('is_active', true)
                        ->withCount('designs')
                        ->orderBy('sort_order')
                        ->orderBy('name'),
                ])
                ->withCount('designs')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
            'areas' => self::AREAS,
            'formats' => self::FORMATS,
            'filters' => $filters,
        ]);

        if ($selectedCategory) {
            $isCategoryLandingPage = count(array_filter($filters, fn ($value): bool => filled($value))) === 1;

            return $response->withViewData('seo', [
                'title' => $selectedCategory->name.' Embroidery Designs',
                'description' => 'Browse '.$selectedCategory->name.' embroidery and textile designs with machine-ready files and instant downloads on TexMela.',
                'canonical' => route('designs.index', ['category' => $selectedCategory->slug]),
                'robots' => $isCategoryLandingPage ? 'index, follow' : 'noindex, nofollow',
            ]);
        }

        return $response;
    }

    public function show(Request $request, Design $design)
    {
        abort_unless($design->status === 'approved' && $design->category?->is_active && $design->files()->exists() && $design->vendor?->vendorProfile?->status === 'approved', 404);

        return Inertia::render('DesignShow', ['design' => $design->load(['vendor.vendorProfile', 'category', 'files']), 'isAuthenticated' => $request->user() !== null]);
    }

    public function vendor(VendorProfile $vendorProfile)
    {
        abort_unless($vendorProfile->status === 'approved', 404);
        $vendorProfile->load('user');

        return Inertia::render('Vendor/Show', ['profile' => $vendorProfile, 'designs' => Design::with('category')->where('vendor_id', $vendorProfile->user_id)->where('status', 'approved')->whereHas('files')->whereHas('category', fn ($category) => $category->where('is_active', true))->latest()->paginate(12)]);
    }
}
