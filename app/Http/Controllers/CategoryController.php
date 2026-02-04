<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        // Get categories for all stores owned by the user
        $categories = Category::whereHas('store', function ($query) {
            $query->where('user_id', Auth::id());
        })->with('store')->get();
        
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        $stores = Store::where('user_id', Auth::id())->get();
        return view('categories.create', compact('stores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'store_id' => 'required|exists:stores,id',
            'name' => 'required|string|max:255',
        ]);

        $store = Store::where('id', $request->store_id)->where('user_id', Auth::id())->firstOrFail();

        Category::create([
            'store_id' => $store->id,
            'name' => $request->name,
        ]);

        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        if ($category->store->user_id !== Auth::id()) {
            abort(403);
        }
        $stores = Store::where('user_id', Auth::id())->get();
        return view('categories.edit', compact('category', 'stores'));
    }

    public function update(Request $request, Category $category)
    {
        if ($category->store->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'store_id' => 'required|exists:stores,id',
            'name' => 'required|string|max:255',
        ]);

        // Verify the new store also belongs to the user
        $store = Store::where('id', $request->store_id)->where('user_id', Auth::id())->firstOrFail();

        $category->update([
            'store_id' => $store->id, // Allow moving category to another store of the same user
            'name' => $request->name,
        ]);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        if ($category->store->user_id !== Auth::id()) {
            abort(403);
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}
