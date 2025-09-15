@extends('layouts.admin')

@section('admin-content')
<div class="flex items-center justify-between mb-4">
    <h2 class="text-xl font-semibold">Products</h2>
    <a href="{{ route('admin.products.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded">Add Product</a>
</div>

<div class="bg-white rounded shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stock</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($products as $product)
            <tr>
                <td class="px-6 py-4 text-sm">{{ $product->id }}</td>
                <td class="px-6 py-4 text-sm">{{ $product->name }}</td>
                <td class="px-6 py-4 text-sm">₹{{ number_format($product->price,2) }}</td>
                <td class="px-6 py-4 text-sm">{{ $product->stock }}</td>
                <td class="px-6 py-4 text-sm text-right space-x-2">
                    <a href="{{ route('admin.products.edit', $product) }}" class="px-3 py-1 border rounded text-sm">Edit</a>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Delete product?')">
                        @csrf @method('DELETE')
                        <button class="px-3 py-1 bg-red-600 text-white rounded text-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">No products yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="p-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
