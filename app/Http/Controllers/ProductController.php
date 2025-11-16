<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         // OLD:
    // $products = Product::latest()->paginate(10); 

    // NEW (Eager Loading):
    $products = Product::with('category')->latest()->paginate(10);

    return view('products.index', compact('products'));


    }


    public function shop()
    {
    // We eager load 'category' to show it on the shop page
    $products = Product::with('category')->latest()->paginate(12);

    return view('shop.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
    return view('products.create', compact('categories'));


    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         // 1. Validate the incoming data
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'category_id' => 'nullable|exists:categories,id',
    ]);

    // 2. Create the new product using the $fillable fields
    Product::create($request->all());

    // 3. Redirect back to the product list with a success message
    return redirect()->route('products.index')
                     ->with('success', 'Product created successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
         // 'Product $product' is Route-Model Binding.
    // Laravel automatically finds the Product with the ID from the URL.
    return view('products.show', compact('product'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
       $categories = Category::all();
    return view('products.edit', compact('product', 'categories'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
          // 1. Validate the data
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
    ]);

    // 2. Update the product
    $product->update($request->all());

    // 3. Redirect back with a success message
    return redirect()->route('products.index')
                     ->with('success', 'Product updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
         // Delete the product from the database
    $product->delete();

    // Redirect back with a success message
    return redirect()->route('products.index')
                     ->with('success', 'Product deleted successfully.');

    }
}
