<?php

namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller; 
use App\Models\Order;
use Illuminate\Http\Request;
use PDF; // alias for Barryvdh\DomPDF\Facade\Pdf

class OrderController extends Controller
{
    /**
     * Place an order from the cart.
     */
    public function checkout(Request $request)
    {
        $user = auth()->user();

        $cartItems = $user->cartItems()->with('product')->get();
        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Cart empty');
        }

        $total = $cartItems->sum(fn($ci) => $ci->product->price * $ci->quantity);

        $order = Order::create([
            'user_id'          => $user->id,
            'total_amount'     => $total,
            'status'           => 'paid',
            'shipping_address' => $request->input('shipping_address'),
        ]);

        foreach ($cartItems as $ci) {
            $order->items()->create([
                'product_id' => $ci->product_id,
                'quantity'   => $ci->quantity,
                'price'      => $ci->product->price,
                'total'      => $ci->product->price * $ci->quantity,
            ]);

            // Optionally reduce stock
            // $ci->product->decrement('stock', $ci->quantity);
        }

        // Clear cart
        $user->cartItems()->delete();

        return redirect()->route('user.orders.index')->with('success', 'Order placed.');
    }

    /**
     * Show logged-in user’s orders.
     */
    public function index()
    {
        $orders = auth()->user()
            ->orders()
            ->with('items.product')
            ->paginate(10);

        return view('user.orders.index', compact('orders'));
    }

    /**
     * Generate PDF invoice for a given order.
     */
    // public function invoice(Order $order)
    // {
    //     // Ensure only owner or admin can view
    //     $this->authorize('view', $order);

    //     $pdf = PDF::loadView('invoices.order', compact('order'));
    //     return $pdf->download("invoice-{$order->id}.pdf");
    // }
public function invoice($id)
{
    $order = Order::with('items.product', 'user')->findOrFail($id);

    $pdf = Pdf::loadView('invoices.order', compact('order'));
    return $pdf->download("invoice-{$order->id}.pdf");
}
}
