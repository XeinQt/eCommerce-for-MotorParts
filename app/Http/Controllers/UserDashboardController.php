<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Start with active products only
        $query = Product::where('status', 'Active');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        // Stock filter
        if ($request->filled('stock')) {
            if ($request->stock === 'in_stock') {
                $query->where('quantity', '>', 0);
            } elseif ($request->stock === 'out_of_stock') {
                $query->where('quantity', '=', 0);
            }
        }

        // Price range filter
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        // Sort by name
        if ($request->filled('sort_name')) {
            if ($request->sort_name === 'a-z') {
                $query->orderBy('name', 'asc');
            } elseif ($request->sort_name === 'z-a') {
                $query->orderBy('name', 'desc');
            }
        }

        // Sort by price
        if ($request->filled('sort_price')) {
            if ($request->sort_price === 'low-high') {
                $query->orderBy('price', 'asc');
            } elseif ($request->sort_price === 'high-low') {
                $query->orderBy('price', 'desc');
            }
        }

        // Default: sort by created_at desc if no sorting specified
        if (!$request->filled('sort_name') && !$request->filled('sort_price')) {
            $query->orderBy('created_at', 'desc');
        }

        $products = $query->get();
        
        // Get all unique categories for filter dropdown
        $categories = Product::where('status', 'Active')->distinct()->pluck('category')->sort()->values();
        
        // Get user's cart count
        $cartCount = Auth::user()->carts()->sum('quantity');
        
        // Get user's wishlist count
        $wishlistCount = Auth::user()->wishlists()->count();
        
        // Get wishlist product IDs to check if products are already in wishlist
        $wishlistProductIds = Auth::user()->wishlists()->pluck('product_id')->toArray();
        
        return view('user.dashboard', compact('products', 'cartCount', 'wishlistCount', 'wishlistProductIds', 'categories'));
    }
}
