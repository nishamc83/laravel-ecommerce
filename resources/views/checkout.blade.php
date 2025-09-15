@extends('layouts.user')

@section('page-title','Checkout')

@section('user-content')
<div class="max-w-2xl mx-auto bg-white rounded shadow p-6">
    <h2 class="text-lg font-semibold mb-4">Checkout</h2>

    <form action="{{ route('checkout') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium">Shipping Address</label>
            <textarea name="shipping_address" class="mt-1 block w-full border rounded px-3 py-2" required>{{ old('shipping_address') }}</textarea>
            @error('shipping_address') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end">
            <a href="{{ route('cart.index') }}" class="mr-2 px-4 py-2 border rounded">Back to Cart</a>
            <button class="px-4 py-2 bg-indigo-600 text-white rounded">Place Order</button>
        </div>
    </form>
</div>
@endsection
