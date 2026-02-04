<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::whereHas('store', function ($query) {
            $query->where('user_id', Auth::id());
        })->with(['store', 'category'])->get();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $stores = Store::where('user_id', Auth::id())->get();
        // Ideally fetch categories via AJAX based on store selection, but for now fetch all user's categories
        $categories = Category::whereHas('store', function ($query) {
            $query->where('user_id', Auth::id());
        })->get();

        return view('products.create', compact('stores', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'store_id' => 'required|exists:stores,id',
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            // 'image_url' => 'nullable|url', // Deprecated in favor of file uploads
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'boolean',
        ]);

        $store = Store::where('id', $request->store_id)->where('user_id', Auth::id())->firstOrFail();

        $product = Product::create([
            'store_id' => $store->id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            // 'image_url' => $request->image_url, 
            'is_active' => $request->has('is_active'),
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                
                $product->images()->create([
                    'image_path' => $path,
                    'display_order' => $index,
                ]);

                // Set the first image as the main image_url for backward compatibility
                if ($index === 0) {
                    $product->update(['image_url' => asset('storage/' . $path)]);
                }
            }
        }

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        if ($product->store->user_id !== Auth::id()) {
            abort(403);
        }
        $stores = Store::where('user_id', Auth::id())->get();
        $categories = Category::whereHas('store', function ($query) {
            $query->where('user_id', Auth::id());
        })->get();

        return view('products.edit', compact('product', 'stores', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        if ($product->store->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'store_id' => 'required|exists:stores,id',
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            // 'image_url' => 'nullable|url',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'boolean',
        ]);

        $store = Store::where('id', $request->store_id)->where('user_id', Auth::id())->firstOrFail();

        $product->update([
            'store_id' => $store->id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            // 'image_url' => $request->image_url,
            'is_active' => $request->has('is_active'),
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                
                $product->images()->create([
                    'image_path' => $path,
                    'display_order' => $product->images()->count() + $index, 
                ]);

                // Update main image if it doesn't have one or if specifically requested (logic can be refined)
                if (empty($product->image_url)) {
                    $product->update(['image_url' => asset('storage/' . $path)]);
                }
            }
        }

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->store->user_id !== Auth::id()) {
            abort(403);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
