<?php

namespace App\Http\Middleware;

use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
            ],
            'cartCount' => fn () => $request->user()?->cartItems()->sum('quantity') ?? 0,
            'wishlistCount' => fn () => $request->user()?->wishlistItems()->count() ?? 0,
            'categories' => fn () => Category::query()
                ->whereNull('parent_id')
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
                ->get(['id', 'parent_id', 'name', 'slug', 'description', 'image_path']),
        ];
    }
}
