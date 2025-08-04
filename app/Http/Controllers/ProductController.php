<?php

namespace App\Http\Controllers;
use Illuminate\Http\RedirectResponse; 
use App\Models\Category;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Products::with('category')->latest()->get();
        $categories = Category::all();
        return view('admin.dashboard', compact('products', 'categories'))->withFragment('products');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): mixed
    {
        $categories = Category::all();
        return view('admin.dashboard', compact('categories'))->withFragment('products');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'required|image|max:2048',
        ]);

        // Store image
        $validated['image'] = $request->file('image')->store('products', 'public');

        Products::create($validated);

        return redirect()->route('admin.dashboard', ['#products'])
               ->with('success', 'Tent product created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Products $product)
    {
        return view('admin.dashboard', compact('product'))->withFragment('products');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Products $product)
    {
        $categories = Category::all();
        return view('admin.dashboard', compact('product', 'categories'))->withFragment('products');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Products $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'sometimes|image|max:2048',
        ]);

        // Handle image update
        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('admin.dashboard', ['#products'])
               ->with('success', 'Tent product updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Products $product)
    {
        // Delete associated image
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.dashboard', ['#products'])
               ->with('success', 'Tent product deleted successfully!');
    }
}