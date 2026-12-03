<?php

namespace App\Http\Controllers;

use App\Models\Design;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController
{
    public function index(Request $request)
    {
        $user = $request->user();
        if ($user->hasRole('vendor')) {
            return $this->vendor($user);
        }

return $this->buyer($user);
    }

    public function vendor($user)
    {
        return Inertia::render('Vendor/Dashboard', ['user' => $user->load('vendorProfile', 'wallet'), 'stats' => ['designs' => $user->designs()->count(), 'approved' => $user->designs()->where('status', 'approved')->count(), 'pending' => $user->designs()->where('status', 'pending_review')->count(), 'earnings' => (float) ($user->wallet?->balance ?? 0)], 'designs' => $user->designs()->with('category')->latest()->limit(8)->get(), 'withdrawals' => $user->withdrawalRequests()->latest()->limit(8)->get(), 'transactions' => $user->wallet?->transactions()->latest()->limit(8)->get() ?? collect()]);
    }

    public function buyer($user)
    {
        return Inertia::render('Buyer/Dashboard', ['user' => $user, 'orders' => $user->orders()->with(['items.design.fileHistory', 'payments'])->latest()->limit(10)->get(), 'recommended' => Design::with('vendor.vendorProfile')->where('status', 'approved')->whereHas('category', fn ($category) => $category->where('is_active', true))->whereHas('vendor.vendorProfile', fn ($profile) => $profile->where('status', 'approved'))->latest()->limit(4)->get()]);
    }
}
