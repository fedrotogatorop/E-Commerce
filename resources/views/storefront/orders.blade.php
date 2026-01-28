@extends('storefront.layout')

@section('title', 'My Orders')

@section('content')
<div class="bg-gray-900 min-h-screen py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-white mb-8">My Orders</h1>

        @if($orders->count() > 0)
            <div class="space-y-4">
                @foreach($orders as $order)
                <a href="{{ route('orders.show', $order) }}" class="block bg-gray-800 rounded-2xl p-6 hover:bg-gray-750 transition">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <span class="text-gray-400 text-sm">Order #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span>
                            <p class="text-white font-semibold mt-1">{{ $order->items->count() }} item(s)</p>
                            <p class="text-gray-400 text-sm">{{ $order->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-xl font-bold text-white">${{ number_format($order->total_amount, 2) }}</span>
                            <span class="px-3 py-1 rounded-full text-sm font-semibold
                                @if($order->status == 'completed') bg-green-500/20 text-green-400
                                @elseif($order->status == 'pending') bg-yellow-500/20 text-yellow-400
                                @elseif($order->status == 'processing') bg-blue-500/20 text-blue-400
                                @elseif($order->status == 'shipped') bg-purple-500/20 text-purple-400
                                @elseif($order->status == 'cancelled') bg-red-500/20 text-red-400
                                @else bg-gray-500/20 text-gray-400 @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @else
            <div class="text-center py-20 bg-gray-800 rounded-2xl">
                <span class="text-8xl">📦</span>
                <h2 class="text-2xl font-semibold text-white mt-6">No orders yet</h2>
                <p class="text-gray-400 mt-2 mb-8">Start shopping to see your orders here.</p>
                <a href="{{ route('shop') }}" class="inline-block bg-indigo-600 text-white px-8 py-3 rounded-xl font-semibold hover:bg-indigo-700 transition">
                    Browse Products
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
