<?php

namespace App\Http\Controllers;

use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{

    public function index()
    {
    // The package automatically gets the cart from the session
    // $cartItems = Cart::content(); // This is a Collection
    // $cartTotal = Cart::total();
    // $cartCount = Cart::count();

    // No logic needed, just return the view.
    // We can access Cart::content() directly in Blade.
    return view('cart.index');
    }

    public function store(Request $request)
    {



        // Find the product by its ID
        $product = Product::findOrFail($request->input('product_id'));

        // Get the quantity from the form, default to 1
        $quantity = (int)$request->input('quantity', 1);

        // Check if there is enough stock
        if ($product->stock < $quantity) {
            return redirect()->back()->with('error', 'Not enough stock available!');
        }

        // Ensure all product attributes are the correct type
        $productId = (int)$product->id;
        $productName = is_array($product->name) ? (string)reset($product->name) : (string)$product->name;
        $productPrice = is_array($product->price) ? (float)reset($product->price) : (float)$product->price;

        // Add the product to the cart
        Cart::add(
    $product->id,
    $product->name, // <-- This is where the error originates
    $quantity,
    $product->price,
    
    
); 

        // Redirect back to the shop page with a success message
        return redirect()->route('shop.index')->with('success', 'Product added to cart!');
    }

    public function destroy($rowId)
    {
        // Remove the item from the cart
        Cart::remove($rowId);

        return redirect()->route('cart.index')->with('success', 'Product removed from cart.');
    }

    public function clear()
    {
        // Destroy the entire cart
        Cart::destroy();

        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }

}