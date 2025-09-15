<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $order->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

    <!-- Invoice Header -->
    <div class="bg-white shadow-md rounded-lg p-6">
        <h1 class="text-2xl font-bold text-gray-800">Invoice</h1>
        <p class="text-gray-600">Invoice #{{ $order->id }}</p>
        <p class="text-gray-600">Date: {{ $order->created_at->format('d M, Y') }}</p>
    </div>

    <!-- Customer Info -->
    <div class="bg-white shadow-md rounded-lg p-6 mt-6">
        <h2 class="text-lg font-semibold text-gray-700">Customer Information</h2>
        <p class="text-gray-600">{{ $order->user->name }}</p>
        <p class="text-gray-600">{{ $order->shipping_address }}</p>
    </div>

    <!-- Items Table -->
    <div class="bg-white shadow-md rounded-lg p-6 mt-6">
        <h2 class="text-lg font-semibold text-gray-700">Order Items</h2>
        <table class="w-full mt-4 border border-gray-300">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2 text-left">Product</th>
                    <th class="px-4 py-2 text-center">Quantity</th>
                    <th class="px-4 py-2 text-right">Price</th>
                    <th class="px-4 py-2 text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr class="border-b">
                    <td class="px-4 py-2">{{ $item->product->name }}</td>
                    <td class="px-4 py-2 text-center">{{ $item->quantity }}</td>
                    <td class="px-4 py-2 text-right font-dejavusans">₹{{ number_format($item->price, 2) }}</td>
                    <td class="px-4 py-2 text-right font-dejavusans">₹{{ number_format($item->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Total -->
    <div class="bg-white shadow-md rounded-lg p-6 mt-6 text-right">
        <p class="text-lg font-bold text-gray-800 font-dejavusans">Grand Total: ₹{{ number_format($order->total_amount, 2) }}</p>
    </div>

</body>
</html>
