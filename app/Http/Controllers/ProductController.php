<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request) {
        $query = Product::query();

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Category filter
        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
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

        // Filter by stock
        if ($request->filled('stock')) {
            if ($request->stock === 'in_stock') {
                $query->where('quantity', '>', 0);
            } elseif ($request->stock === 'out_of_stock') {
                $query->where('quantity', '=', 0);
            } elseif ($request->stock === 'low_stock') {
                $query->where('quantity', '>', 0)->where('quantity', '<=', 10);
            }
        }

        // Filter by price range
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        // Default: if no sorting is specified, sort by created_at desc
        if (!$request->filled('sort_name') && !$request->filled('sort_price')) {
            $query->orderBy('created_at', 'desc');
        }

        $products = $query->get();
        
        // Get all unique categories for filter dropdown
        $categories = Product::distinct()->pluck('category')->sort()->values();

        return view('products.product', compact('products', 'categories'));
   }

    public function store(Request $request) {

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'required|string|max:255',
        ]);

        $exists = Product::where('name', $validated['name'])
                    ->where('category', $validated['category'])
                    ->where('description', $validated['description'])
                    ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'This product already exists in the database!');
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }
        Product::create([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'category' => $validated['category'],
            'quantity' => $validated['quantity'],
            'image' => $imagePath,
             'description' => $validated['description'],
        ]);

        return redirect()->route('products.product')->with('success', 'Product added successfully!');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'required|string|max:255',
        ]);

        // Check if another product with same name, category, and description exists (excluding current product)
        $exists = Product::where('name', $validated['name'])
                    ->where('category', $validated['category'])
                    ->where('description', $validated['description'])
                    ->where('id', '!=', $product->id)
                    ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'This product already exists!');
        }

        $product->name = $request->name;
        $product->price = $request->price;
        $product->category = $request->category;
        $product->quantity = $request->quantity;
        $product->description = $request->description;

        // ✅ Handle new image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $product->image = $imagePath;
        }

        $product->save();

        return redirect()->route('products.product')->with('success', 'Product updated successfully!');
    }

    public function deactivate($id)
    {
        $product = Product::findOrFail($id);
        $product->status = 'Inactive';
        $product->save();

        return redirect()->back()->with('success', 'Product has been marked as Inactive.');
    }

    public function activate($id)
    {
        $product = Product::findOrFail($id);
        $product->status = 'Active';
        $product->save();

        return redirect()->back()->with('success', 'Product has been activated successfully.');
    }

    // Resource methods (required by Route::resource)
    public function create()
    {
        return redirect()->route('products.product');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return redirect()->route('products.product');
    }

    public function edit($id)
    {
        return redirect()->route('products.product');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->back()->with('success', 'Product deleted successfully!');
    }
}
