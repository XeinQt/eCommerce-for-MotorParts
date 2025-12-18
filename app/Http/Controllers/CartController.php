<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        if (Auth::user()->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Admins cannot access cart functionality.');
        }

        $carts = Auth::user()->carts()->with('product')->get();
        $total = $carts->sum(function ($cart) {
            return $cart->product->price * $cart->quantity;
        });
        
        return view('user.cart', compact('carts', 'total'));
    }

    public function store(Request $request, Product $product)
    {
        if (Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'Admins cannot add items to cart.');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $product->quantity,
        ]);

        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($cart) {
            $cart->quantity += $request->quantity;
            $cart->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $request->quantity,
            ]);
        }

        return redirect()->back()->with('success', 'Product added to cart!')->with('scroll_to_top', true);
    }

    public function update(Request $request, Cart $cart)
    {
        if (Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'Admins cannot modify cart.');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $cart->product->quantity,
        ]);

        $cart->update(['quantity' => $request->quantity]);

        return redirect()->back()->with('success', 'Cart updated!');
    }

    public function destroy(Cart $cart)
    {
        if (Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'Admins cannot remove items from cart.');
        }

        $cart->delete();
        return redirect()->back()->with('success', 'Item removed from cart!');
    }
}
