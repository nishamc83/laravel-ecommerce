@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Order #{{ $order->id }}</h1>

    <div class="bg-white p-4 rounded shadow">
        <p><strong>User ID:</strong> {{ $order->user_id }}</p>
        <p><strong>Status:</strong> {{ $order->status }}</p>
        <p><strong>Total Amount:</strong> ₹{{ number_format($order->total_amount, 2) }}</p>
        <p><strong>Shipping Address:</strong><br>{!! nl2br(e($order->shipping_address)) !!}</p>
    </div>

    <div class="mt-6">
        <a href="{{ route('admin.orders.index') }}" 
           class="px-4 py-2 bg-gray-700 text-white rounded hover:bg-gray-800">
            Back to Orders
        </a>
        
    </div>
</div>
@endsection
