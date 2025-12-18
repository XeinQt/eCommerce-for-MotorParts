<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        if (Auth::user()->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Admins cannot access wishlist functionality.');
        }

        $wishlists = Auth::user()->wishlists()->with('product')->get();
        
        return view('user.wishlist', compact('wishlists'));
    }

    public function store(Product $product)
    {
        if (Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'Admins cannot add items to wishlist.');
        }

        $wishlist = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if (!$wishlist) {
            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
            ]);
            return redirect()->back()->with('success', 'Product added to wishlist!');
        }

        return redirect()->back()->with('info', 'Product already in wishlist!');
    }

    public function destroy(Wishlist $wishlist)
    {
        if (Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'Admins cannot remove items from wishlist.');
        }

        $wishlist->delete();
        return redirect()->back()->with('success', 'Item removed from wishlist!');
    }
}
