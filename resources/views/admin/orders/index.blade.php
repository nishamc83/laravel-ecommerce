@extends('layouts.admin')

@section('admin-content')
<h2 class="text-xl font-semibold mb-4">Orders</h2>

<div class="bg-white rounded shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order #</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>

        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($orders as $order)
            <tr>
                <td class="px-6 py-4 text-sm">{{ $order->id }}</td>
                <td class="px-6 py-4 text-sm">{{ $order->user->name }}</td>
                <td class="px-6 py-4 text-sm">₹{{ number_format($order->total_amount,2) }}</td>
                <td class="px-6 py-4 text-sm">{{ ucfirst($order->status) }}</td>
                <td class="px-6 py-4 text-sm text-right">
                    <a href="{{ route('admin.orders.show', $order) }}" class="px-3 py-1 border rounded">View</a>
                  
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">No orders yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="p-4">
        {{ $orders->links() }}
    </div>
</div>
@endsection
