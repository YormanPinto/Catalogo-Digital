<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stores = Store::where('user_id', Auth::id())->get();
        return view('stores.index', compact('stores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('stores.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:stores',
            'whatsapp_number' => 'required|string|max:20',
            'logo_url' => 'nullable|url',
            'description' => 'nullable|string',
            'currency' => 'required|string|size:3',
        ]);

        Store::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'slug' => Str::slug($request->slug), // Ensure slug format
            'whatsapp_number' => $request->whatsapp_number,
            'logo_url' => $request->logo_url,
            'description' => $request->description,
            'currency' => $request->currency,
        ]);

        return redirect()->route('stores.index')->with('success', 'Store created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Store $store)
    {
        // Check authorization if needed
        return view('stores.show', compact('store'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Store $store)
    {
        if ($store->user_id !== Auth::id()) {
            abort(403);
        }
        return view('stores.edit', compact('store'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Store $store)
    {
        if ($store->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:stores,slug,' . $store->id,
            'whatsapp_number' => 'required|string|max:20',
            'logo_url' => 'nullable|url',
            'description' => 'nullable|string',
            'currency' => 'required|string|size:3',
        ]);

        $store->update([
            'name' => $request->name,
            'slug' => Str::slug($request->slug),
            'whatsapp_number' => $request->whatsapp_number,
            'logo_url' => $request->logo_url,
            'description' => $request->description,
            'currency' => $request->currency,
        ]);

        return redirect()->route('stores.index')->with('success', 'Store updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Store $store)
    {
        if ($store->user_id !== Auth::id()) {
            abort(403);
        }

        $store->delete();

        return redirect()->route('stores.index')->with('success', 'Store deleted successfully.');
    }
}
