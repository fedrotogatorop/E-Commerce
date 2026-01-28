@extends('storefront.layout')

@section('title', 'Order Confirmed')

@section('content')
<div class="bg-gray-900 min-h-screen py-12">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <!-- Success Animation -->
        <div class="mb-8">
            <div class="w-24 h-24 bg-gradient-to-br from-green-400 to-emerald-600 rounded-full flex items-center justify-center mx-auto shadow-lg shadow-green-500/30">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
        </div>

        <h1 class="text-4xl font-bold text-white mb-4">Order Confirmed!</h1>
        <p class="text-gray-400 text-lg mb-8">Thank you for your purchase. Your order has been received.</p>

        <!-- Order Details Card -->
        <div class="bg-gray-800 rounded-2xl p-8 text-left mb-8">
            <div class="flex justify-between items-center mb-6 pb-6 border-b border-gray-700">
                <div>
                    <span class="text-gray-400 text-sm">Order Number</span>
                    <p class="text-white text-xl font-bold">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                </div>
                <span class="bg-yellow-500/20 text-yellow-400 px-4 py-2 rounded-full text-sm font-semibold">
                    {{ ucfirst($order->status) }}
                </span>
            </div>

            <h3 class="text-white font-semibold mb-4">Order Items</h3>
            <div class="space-y-4 mb-6">
                @foreach($order->items as $item)
                <div class="flex justify-between">
                    <div>
                        <span class="text-white">{{ $item->product_name }}</span>
                        <span class="text-gray-400 text-sm ml-2">x{{ $item->quantity }}</span>
                    </div>
                    <span class="text-white">${{ number_format($item->price * $item->quantity, 2) }}</span>
                </div>
                @endforeach
            </div>

            <div class="border-t border-gray-700 pt-4">
                <div class="flex justify-between text-xl font-bold">
                    <span class="text-white">Total Paid</span>
                    <span class="text-green-400">${{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Shipping Address -->
        <div class="bg-gray-800 rounded-2xl p-6 text-left mb-8">
            <h3 class="text-white font-semibold mb-3">Shipping To</h3>
            <p class="text-gray-400">
                {{ $order->shipping_address['address_line_1'] }}<br>
                @if($order->shipping_address['address_line_2'])
                    {{ $order->shipping_address['address_line_2'] }}<br>
                @endif
                {{ $order->shipping_address['city'] }}, {{ $order->shipping_address['state'] }} {{ $order->shipping_address['postal_code'] }}<br>
                {{ $order->shipping_address['country'] }}<br>
                Phone: {{ $order->shipping_address['phone'] }}
            </p>
        </div>

        <div class="flex gap-4">
            <a href="{{ route('orders.index') }}" class="flex-1 bg-gray-700 text-white py-3 rounded-xl hover:bg-gray-600 transition">
                View My Orders
            </a>
            <a href="{{ route('shop') }}" class="flex-1 bg-indigo-600 text-white py-3 rounded-xl hover:bg-indigo-700 transition">
                Continue Shopping
            </a>
        </div>
    </div>
</div>
@endsection
