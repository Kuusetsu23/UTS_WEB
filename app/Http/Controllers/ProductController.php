<?php

namespace App\Http\Controllers;

use App\Models\categories;
use App\Models\products;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     *students=products  major=categories
     */
    public function index()
    {
        $products = products::with('categories')->get(); 
        return view('products.index', compact('products'));
    }

    public function show(string $id)
    {
        $products = products::with('categories')->findOrFail($id);
        return view('products.show', compact('products'));
    }

    public function create()
    {
        $categorie = categories::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'              => 'required|string|max:255',
            'category_id'       => 'required|string|catrgory:product,',
            'price'             => 'required|string|max:255', 
            'stock'             => 'required|string|max:255', 
            'description'       => 'required|string|max:255',
        ]);

        $validated['categories_id'] = $validated['categories'];

        products::create($validated);

        return redirect()->route('products.index')->with('success', 'product added successfully!');
    }

    public function edit(string $id)
    {
        $product = products::findOrFail($id);
        $majors = categories::all();
        return view('products.edit', compact('product', 'majors'));
    }

    public function update(Request $request, string $id)
    {
        $product = products::findOrFail($id);

        $validated = $request->validate([
            'name'              => 'required|string|max:255',
            'category_id'       => 'required|string|catrgory:product,' . $id,
            'price'             => 'required|string|max:255', 
            'stock'             => 'required|string|max:255', 
            'description'       => 'required|string|max:255', 
        ]);

    
        $validated['category_id'] = $validated['category'];

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'products updated successfully!');
    }

    public function destroy(string $id)
    {
        $product = products::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'products deleted successfully!');
    }
}