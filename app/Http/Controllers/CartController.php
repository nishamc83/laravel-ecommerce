<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;

class CartController extends Controller
{
//     public function index()
// {
//     $cartItems = auth()->user()->cartItems()->with('product')->get();
//     $total = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);

//     return view('user.cart.index', compact('cartItems', 'total'));
// }


public function index()
{
    $cart = session()->get('cart', []);
    $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
    
    return view('user.cart.index', compact('cart', 'total'));
}

    // Add product to cart
    public function add(Request $request, Product $product)
    {
                $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity']++;
        } else {
            $cart[$product->id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image,
            ];
           
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Product added to cart!');
    }

    // Remove product from cart
    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Product removed!');
    }

    // Checkout
    public function checkout(Request $request)
{
    $cart = session()->get('cart', []);
    $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

    if (empty($cart)) {
        return redirect()->route('user.cart.index')->with('error', 'Your cart is empty.');
    }

    // Validate shipping address (you had this in blade)
    $request->validate([
        'shipping_address' => 'required|string|max:500',
    ]);

    // Create the order
    $order = \App\Models\Order::create([
        'user_id'          => auth()->id(),
        'total_amount'     => $total,   
        'status'           => 'Pending',
        'shipping_address' => $request->shipping_address,
    ]);

    // Store order items
    foreach ($cart as $productId => $item) {
        $order->items()->create([
            'product_id' => $productId,
            'quantity'   => $item['quantity'],
            'price'      => $item['price'],
            'total'      => $item['price'] * $item['quantity'],
        ]);
    }

    // Clear cart
    session()->forget('cart');

    return redirect()->route('user.orders.index')->with('success', 'Order placed successfully!');
}

}
