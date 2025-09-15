@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">My Orders</h1>

    @forelse($orders as $order)
        <div class="border rounded-lg p-4 mb-4 bg-white shadow">
            <div class="flex justify-between items-center">
                <div>
                    <p class="font-semibold">Order #{{ $order->id }}</p>
                    <p class="text-sm text-gray-600">Status: {{ ucfirst($order->status) }}</p>
                    <p class="text-sm text-gray-600">Total: ₹{{ number_format($order->total_amount, 2) }}</p>
                </div>
                <a href="{{ route('user.orders.invoice', $order->id) }}" 
                   class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-500">
                    Download Invoice
                </a>
            </div>
        </div>
    @empty
        <p class="text-gray-600">You haven’t placed any orders yet.</p>
    @endforelse

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</div>
@endsection
