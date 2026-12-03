<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Design;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ShoppingController
{
    public function cart(Request $request)
    {
        return Inertia::render('Cart', [
            'items' => $request->user()->cartItems()->with(['design.vendor.vendorProfile', 'design.category'])->latest()->get(),
        ]);
    }

    public function wishlist(Request $request)
    {
        return Inertia::render('Wishlist', [
            'items' => $request->user()->wishlistItems()->with(['design.vendor.vendorProfile', 'design.category'])->latest()->get(),
        ]);
    }

    public function addToCart(Request $request, Design $design)
    {
        $this->ensureBuyable($design);

        $item = CartItem::updateOrCreate(
            ['user_id' => $request->user()->id, 'design_id' => $design->id],
            ['quantity' => 1],
        );

        return response()->json(['message' => 'Design added to your cart.', 'cartCount' => $request->user()->cartItems()->sum('quantity'), 'itemId' => $item->id]);
    }

    public function removeFromCart(Request $request, Design $design)
    {
        $request->user()->cartItems()->where('design_id', $design->id)->delete();

        return response()->json(['message' => 'Design removed from your cart.', 'cartCount' => $request->user()->cartItems()->sum('quantity')]);
    }

    public function toggleWishlist(Request $request, Design $design)
    {
        $this->ensureBuyable($design);

        $wishlist = Wishlist::where('user_id', $request->user()->id)->where('design_id', $design->id)->first();
        if ($wishlist) {
            $wishlist->delete();
            $isWishlisted = false;
        } else {
            Wishlist::create(['user_id' => $request->user()->id, 'design_id' => $design->id]);
            $isWishlisted = true;
        }

        return response()->json(['isWishlisted' => $isWishlisted, 'wishlistCount' => $request->user()->wishlistItems()->count(), 'message' => $isWishlisted ? 'Design added to your wishlist.' : 'Design removed from your wishlist.']);
    }

    private function ensureBuyable(Design $design): void
    {
        abort_unless(
            $design->status === 'approved'
            && $design->category?->is_active
            && $design->files()->exists()
            && $design->vendor?->vendorProfile?->status === 'approved',
            404,
        );
    }
}
