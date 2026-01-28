@extends('storefront.layout')

@section('title', 'Shopping Cart')

@section('content')
<div class="bg-gray-900 min-h-screen py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-white mb-8">Shopping Cart</h1>

        @if($cart && $cart->items->count() > 0)
            <div class="bg-gray-800 rounded-2xl overflow-hidden">
                <!-- Cart Items -->
                <div class="divide-y divide-gray-700">
                    @foreach($cart->items as $item)
                    <div class="p-6 flex items-center gap-6">
                        <!-- Product Image -->
                        <div class="w-24 h-24 bg-gradient-to-br from-gray-700 to-gray-600 rounded-xl flex items-center justify-center flex-shrink-0">
                            <span class="text-4xl">📦</span>
                        </div>

                        <!-- Product Info -->
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-white">{{ $item->variant->product->name }}</h3>
                            <p class="text-gray-400 text-sm mt-1">
                                @if($item->variant->attributes)
                                    @foreach($item->variant->attributes as $key => $value)
                                        {{ ucfirst($key) }}: {{ $value }}{{ !$loop->last ? ', ' : '' }}
                                    @endforeach
                                @else
                                    SKU: {{ $item->variant->sku }}
                                @endif
                            </p>
                            <p class="text-green-400 font-semibold mt-1">${{ number_format($item->variant->price, 2) }}</p>
                        </div>

                        <!-- Quantity -->
                        <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->variant->stock }}"
                                class="w-20 bg-gray-700 border-gray-600 rounded-lg text-white text-center py-2 focus:ring-indigo-500">
                            <button type="submit" class="text-indigo-400 hover:text-indigo-300 text-sm">Update</button>
                        </form>

                        <!-- Subtotal -->
                        <div class="text-right">
                            <span class="text-white font-semibold">${{ number_format($item->variant->price * $item->quantity, 2) }}</span>
                        </div>

                        <!-- Remove -->
                        <form action="{{ route('cart.remove', $item) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-300 p-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                    @endforeach
                </div>

                <!-- Cart Summary -->
                <div class="bg-gray-750 p-6 border-t border-gray-700">
                    <div class="flex justify-between items-center mb-6">
                        <span class="text-xl text-gray-300">Total</span>
                        <span class="text-3xl font-bold text-white">${{ number_format($total, 2) }}</span>
                    </div>
                    
                    <div class="flex gap-4">
                        <a href="{{ route('shop') }}" class="flex-1 text-center bg-gray-700 text-white py-3 rounded-xl hover:bg-gray-600 transition">
                            Continue Shopping
                        </a>
                        @auth
                            <a href="{{ route('checkout.index') }}" class="flex-1 text-center bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-xl font-semibold hover:from-indigo-700 hover:to-purple-700 transition">
                                Proceed to Checkout
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="flex-1 text-center bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-xl font-semibold hover:from-indigo-700 hover:to-purple-700 transition">
                                Login to Checkout
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-20 bg-gray-800 rounded-2xl">
                <span class="text-8xl">🛒</span>
                <h2 class="text-2xl font-semibold text-white mt-6">Your cart is empty</h2>
                <p class="text-gray-400 mt-2 mb-8">Looks like you haven't added anything yet.</p>
                <a href="{{ route('shop') }}" class="inline-block bg-indigo-600 text-white px-8 py-3 rounded-xl font-semibold hover:bg-indigo-700 transition">
                    Start Shopping
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
