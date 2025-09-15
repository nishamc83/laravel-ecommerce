@extends('layouts.admin')

@section('admin-content')
<h2 class="text-xl font-semibold mb-4">Create Product</h2>

<form action="{{ route('admin.products.store') }}" 
      method="POST" 
      enctype="multipart/form-data" 
      class="bg-white p-6 rounded shadow space-y-4">

    @csrf

    {{-- Name --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Product Name</label>
        <input name="name" type="text" 
               class="mt-1 block w-full border rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500" 
               value="{{ old('name') }}" required>
        @error('name') 
            <p class="text-xs text-red-600">{{ $message }}</p> 
        @enderror
    </div>

    {{-- Price --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Price</label>
        <input name="price" type="number" step="0.01"
               class="mt-1 block w-full border rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500" 
               value="{{ old('price') }}" required>
        @error('price') 
            <p class="text-xs text-red-600">{{ $message }}</p> 
        @enderror
    </div>

    {{-- Stock --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Stock</label>
        <input name="stock" type="number" min="0"
               class="mt-1 block w-full border rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500" 
               value="{{ old('stock') }}" required>
        @error('stock') 
            <p class="text-xs text-red-600">{{ $message }}</p> 
        @enderror
    </div>

    {{-- Description --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Description</label>
        <textarea name="description" rows="3"
                  class="mt-1 block w-full border rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('description') }}</textarea>
        @error('description') 
            <p class="text-xs text-red-600">{{ $message }}</p> 
        @enderror
    </div>

    {{-- Image --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Product Image</label>
        <input name="image" type="file" 
               class="mt-1 block w-full text-sm text-gray-700 border rounded px-2 py-2 cursor-pointer bg-gray-50">
        @error('image') 
            <p class="text-xs text-red-600">{{ $message }}</p> 
        @enderror
    </div>

    {{-- Submit --}}
    <div class="flex justify-end">
        <button type="submit" 
                class="px-5 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-500">
            Save Product
        </button>
    </div>
</form>

@endsection
