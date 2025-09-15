@extends('layouts.user')

@section('page-title','Products')

@section('user-content')
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @forelse($products as $product)
    <div class="bg-white rounded shadow p-4 flex flex-col">
        @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="h-40 object-cover rounded mb-3">
        @else
            <div class="h-40 bg-gray-100 rounded mb-3 flex items-center justify-center text-gray-400">No Image</div>
        @endif

        <h3 class="font-semibold text-lg">{{ $product->name }}</h3>
        <p class="text-sm text-gray-500 mt-1 flex-1">{{ Str::limit($product->description, 100) }}</p>

        <div class="mt-3 flex items-center justify-between">
            <div class="text-lg font-semibold">₹{{ number_format($product->price,2) }}</div>
            <form action="{{ route('cart.store') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button class="px-3 py-1 bg-indigo-600 text-white rounded text-sm">Add</button>
            </form>
        </div>
    </div>
    @empty
    <div class="col-span-4 text-center text-gray-500">No products found.</div>
    @endforelse
</div>

<div class="mt-6">
    {{ $products->links() }}
</div>
@endsection
