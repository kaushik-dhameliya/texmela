<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class PurchaseHistoryController
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        return Inertia::render('Buyer/Purchases', ['user' => $user, 'orders' => $user->orders()->with(['items.design.fileHistory', 'payments'])->latest()->paginate(15)->withQueryString()]);
    }
}
