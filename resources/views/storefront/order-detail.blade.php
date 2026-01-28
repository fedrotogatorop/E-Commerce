@extends('storefront.layout')

@section('title', 'Order Details')

@section('content')
<div class="bg-gray-900 min-h-screen py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <a href="{{ route('orders.index') }}" class="inline-flex items-center text-gray-400 hover:text-white mb-6">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back to Orders
        </a>

        <div class="flex justify-between items-start mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white">Order #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</h1>
                <p class="text-gray-400 mt-1">Placed on {{ $order->created_at->format('F d, Y h:i A') }}</p>
            </div>
            <span class="px-4 py-2 rounded-full text-sm font-semibold
                @if($order->status == 'completed') bg-green-500/20 text-green-400
                @elseif($order->status == 'pending') bg-yellow-500/20 text-yellow-400
                @elseif($order->status == 'processing') bg-blue-500/20 text-blue-400
                @elseif($order->status == 'shipped') bg-purple-500/20 text-purple-400
                @elseif($order->status == 'cancelled') bg-red-500/20 text-red-400
                @else bg-gray-500/20 text-gray-400 @endif">
                {{ ucfirst($order->status) }}
            </span>
        </div>

        <!-- Order Status Timeline -->
        <div class="bg-gray-800 rounded-2xl p-6 mb-8">
            <h2 class="text-lg font-semibold text-white mb-6">Order Status</h2>
            <div class="flex items-center justify-between">
                @php
                    $statuses = ['pending', 'paid', 'processing', 'shipped', 'completed'];
                    $currentIndex = array_search($order->status, $statuses);
                @endphp
                @foreach($statuses as $index => $status)
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center 
                            {{ $index <= $currentIndex ? 'bg-indigo-600 text-white' : 'bg-gray-700 text-gray-500' }}">
                            @if($index < $currentIndex)
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            @else
                                {{ $index + 1 }}
                            @endif
                        </div>
                        <span class="text-xs mt-2 {{ $index <= $currentIndex ? 'text-white' : 'text-gray-500' }}">{{ ucfirst($status) }}</span>
                    </div>
                    @if($index < count($statuses) - 1)
                        <div class="flex-1 h-1 mx-2 {{ $index < $currentIndex ? 'bg-indigo-600' : 'bg-gray-700' }}"></div>
                    @endif
                @endforeach
            </div>
        </div>

        <!-- Order Items -->
        <div class="bg-gray-800 rounded-2xl p-6 mb-8">
            <h2 class="text-lg font-semibold text-white mb-6">Order Items</h2>
            <div class="space-y-4">
                @foreach($order->items as $item)
                <div class="flex items-center gap-4 p-4 bg-gray-750 rounded-xl">
                    <div class="w-16 h-16 bg-gradient-to-br from-gray-700 to-gray-600 rounded-lg flex items-center justify-center">
                        <span class="text-2xl">📦</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-white font-medium">{{ $item->product_name }}</h3>
                        @if($item->variant_attributes)
                            <p class="text-gray-400 text-sm">
                                @foreach($item->variant_attributes as $key => $value)
                                    {{ ucfirst($key) }}: {{ $value }}{{ !$loop->last ? ', ' : '' }}
                                @endforeach
                            </p>
                        @endif
                    </div>
                    <div class="text-right">
                        <p class="text-white">${{ number_format($item->price, 2) }} x {{ $item->quantity }}</p>
                        <p class="text-green-400 font-semibold">${{ number_format($item->price * $item->quantity, 2) }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="border-t border-gray-700 mt-6 pt-6">
                <div class="flex justify-between text-xl font-bold">
                    <span class="text-white">Total</span>
                    <span class="text-green-400">${{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Shipping Address -->
        <div class="bg-gray-800 rounded-2xl p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Shipping Address</h2>
            <p class="text-gray-400">
                {{ $order->shipping_address['address_line_1'] }}<br>
                @if(!empty($order->shipping_address['address_line_2']))
                    {{ $order->shipping_address['address_line_2'] }}<br>
                @endif
                {{ $order->shipping_address['city'] }}, {{ $order->shipping_address['state'] }} {{ $order->shipping_address['postal_code'] }}<br>
                {{ $order->shipping_address['country'] }}<br>
                Phone: {{ $order->shipping_address['phone'] }}
            </p>
        </div>
    </div>
</div>
@endsection
