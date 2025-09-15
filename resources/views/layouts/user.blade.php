@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">User Dashboard</h1>
        <div class="flex items-center space-x-3">
            <a href="{{ route('cart.index') }}" class="inline-flex items-center px-3 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-500">
                Cart
            </a>
            <a href="{{ route('orders.index') }}" class="inline-flex items-center px-3 py-2 border rounded hover:bg-gray-50">
                Orders
            </a>
        </div>
    </div>

    <div>
        <p class="text-gray-600">Welcome, {{ auth()->user()->name }}!</p>
    </div>
</div>
@endsection
