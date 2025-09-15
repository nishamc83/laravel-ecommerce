@extends('layouts.admin')

@section('admin-content')
<h2 class="text-xl font-semibold mb-4">Edit Product</h2>

<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 gap-4">
        <div>
            <label class="block text-sm font-medium">Name</label>
            <input name="name" value="{{ old('name', $product->name) }}" class="mt-1 block w-full border rounded px-3 py-2" />
            @error('name') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Price</label>
            <input name="price" type="number" step="0.01" value="{{ old('price', $product->price) }}" class="mt-1 block w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label class="block text-sm font-medium">Stock</label>
            <input name="stock" type="number" value="{{ old('stock', $product->stock) }}" class="mt-1 block w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label class="block text-sm font-medium">Description</label>
            <textarea name="description" class="mt-1 block w-full border rounded px-3 py-2">{{ old('description', $product->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium">Image</label>
            <input name="image" type="file" class="mt-1 block w-full" />
            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" alt="" class="mt-2 h-20">
            @endif
        </div>

        <div class="flex justify-end">
            <a href="{{ route('admin.products.index') }}" class="mr-2 px-4 py-2 border rounded">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Update</button>
        </div>
    </div>
</form>
@endsection
