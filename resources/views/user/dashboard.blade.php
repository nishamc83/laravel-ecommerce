@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6 space-y-8">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-800">Welcome, {{ auth()->user()->name }}</h1>
        <div class="flex items-center space-x-3">
            <a href="{{ route('user.cart.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-500">
                🛒 Cart
            </a>
            <a href="{{ route('user.orders.index') }}" 
               class="inline-flex items-center px-4 py-2 border rounded-lg shadow hover:bg-gray-50">
                📦 My Orders
            </a>
        </div>
    </div>

    {{-- Products Grid --}}
    <h2 class="text-2xl font-semibold text-gray-700">Available Products</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            <div class="bg-white shadow rounded-lg overflow-hidden hover:shadow-lg transition">
                <img src="{{ asset('images/products/' . $product->image) ?? 'https://via.placeholder.com/300x200' }}" 
                     alt="{{ $product->name }}" 
                     class="w-full h-60 object-cover">
                <div class="p-4 space-y-2">
                    <h3 class="text-lg font-bold text-gray-800">{{ $product->name }}</h3>
                    <p class="text-gray-600 text-sm line-clamp-2">{{ $product->description }}</p>
                    <p class="text-indigo-600 font-semibold text-lg">₹{{ number_format($product->price, 2) }}</p>

                    <form action="{{ route('user.cart.add', $product->id) }}" method="POST" class="mt-3">

                        @csrf
                        <div class="flex items-center space-x-2">
                            <input type="number" name="quantity" value="1" min="1"
                                   class="w-16 px-2 py-1 border rounded">
                            <button type="submit" 
                                    class="flex-1 bg-indigo-600 text-white py-2 px-3 rounded hover:bg-indigo-500">
                                Add to Cart
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <p class="col-span-full text-gray-500">No products available.</p>
        @endforelse
    </div>

</div>
@endsection
