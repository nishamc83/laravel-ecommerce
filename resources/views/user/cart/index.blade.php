@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6">

    <h1 class="text-3xl font-bold mb-6">My Cart</h1>

    {{-- Success message --}}
    @if(session('success'))
        <div class="p-3 bg-green-100 text-green-800 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(empty($cart) || count($cart) === 0)
        <p class="text-gray-600">Your cart is empty.</p>
        <a href="{{ route('user.dashboard') }}" class="mt-4 inline-block px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-500">
            Browse Products
        </a>
    @else
        {{-- Cart Table --}}
        <table class="w-full border-collapse mb-6">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="p-3">Product</th>
                    <th class="p-3">Price</th>
                    <th class="p-3">Quantity</th>
                    <th class="p-3">Total</th>
                    <th class="p-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $productId => $item)
                    <tr class="border-b">
                        <td class="p-3 flex items-center space-x-3">
                            <img src="{{ $item['image'] ? asset('images/products/' . $item['image']) : 'https://via.placeholder.com/60' }}" 
                                 alt="{{ $item['name'] }}" class="w-16 h-16 object-cover rounded">
                            <span>{{ $item['name'] }}</span>
                        </td>
                        <td class="p-3">₹{{ number_format($item['price'], 2) }}</td>
                        <td class="p-3">{{ $item['quantity'] }}</td>
                        <td class="p-3">₹{{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                        <td class="p-3">
                            <form action="{{ route('user.cart.remove', $productId) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-400">
                                    Remove
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Total --}}
        <div class="text-right mb-6">
            <strong>Total: ₹{{ number_format($total, 2) }}</strong>
        </div>

        {{-- Checkout Form --}}
        <form action="{{ route('user.cart.checkout') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block mb-1 font-medium">Shipping Address</label>
                <textarea name="shipping_address" rows="3" class="w-full border rounded px-3 py-2" required>{{ old('shipping_address') }}</textarea>
            </div>
            <button type="submit" class="px-5 py-2 bg-green-600 text-white rounded hover:bg-green-500">
                Checkout
            </button>
        </form>
    @endif

</div>
@endsection
