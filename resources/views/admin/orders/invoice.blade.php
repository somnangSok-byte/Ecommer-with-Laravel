<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice #{{ $order->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>@media print { .no-print { display: none; } }</style>
</head>
<body class="bg-white p-8 max-w-2xl mx-auto">
    <div class="flex justify-between border-b pb-4 mb-4">
        <div>
            <h1 class="text-2xl font-bold">MyShop</h1>
            <p class="text-gray-500">វិក្កយបត្រ / Invoice</p>
        </div>
        <div class="text-right">
            <p class="font-bold">#{{ $order->id }}</p>
            <p>{{ $order->created_at->format('d/m/Y H:i') }}</p>
            <p>{{ $order->status_label }}</p>
        </div>
    </div>

    <div class="mb-4">
        <p class="font-semibold">{{ $order->customer_name }}</p>
        <p>{{ $order->phone }}</p>
        <p>{{ $order->address }}</p>
    </div>

    <table class="w-full text-left mb-4">
        <thead class="border-b">
            <tr><th class="py-2">ផលិតផល</th><th>ចំនួន</th><th>តម្លៃ</th><th class="text-right">សរុប</th></tr>
        </thead>
        <tbody>
        @foreach($order->items as $item)
            <tr class="border-b">
                <td class="py-2">{{ $item->product->name ?? '(ផលិតផលត្រូវបានលុប)' }}</td>
                <td>{{ $item->quantity }}</td>
                <td>${{ number_format($item->price, 2) }}</td>
                <td class="text-right">${{ number_format($item->price * $item->quantity, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <p class="text-right text-xl font-bold">សរុប: ${{ number_format($order->total, 2) }}</p>

    <button onclick="window.print()" class="no-print mt-6 bg-gray-900 text-white px-6 py-2 rounded">🖨 បោះពុម្ព</button>
</body>
</html>