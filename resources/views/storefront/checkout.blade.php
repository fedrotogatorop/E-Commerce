@extends('storefront.layout')

@section('title', 'Checkout')

@section('content')
<div class="bg-gray-900 min-h-screen py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-white mb-8">Checkout</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Shipping Form -->
            <div class="lg:col-span-2">
                <form action="{{ route('checkout.process') }}" method="POST" class="bg-gray-800 rounded-2xl p-8">
                    @csrf
                    <h2 class="text-xl font-semibold text-white mb-6">Shipping Information</h2>

                    @if($errors->any())
                        <div class="bg-red-500/20 border border-red-500 rounded-lg p-4 mb-6">
                            <ul class="text-red-400 text-sm">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="text-sm text-gray-400 block mb-2">Address Line 1 *</label>
                            <input type="text" name="address_line_1" value="{{ old('address_line_1') }}" required
                                class="w-full bg-gray-700 border-gray-600 rounded-lg text-white px-4 py-3 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-sm text-gray-400 block mb-2">Address Line 2</label>
                            <input type="text" name="address_line_2" value="{{ old('address_line_2') }}"
                                class="w-full bg-gray-700 border-gray-600 rounded-lg text-white px-4 py-3 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="text-sm text-gray-400 block mb-2">City *</label>
                            <input type="text" name="city" value="{{ old('city') }}" required
                                class="w-full bg-gray-700 border-gray-600 rounded-lg text-white px-4 py-3 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="text-sm text-gray-400 block mb-2">State/Province *</label>
                            <input type="text" name="state" value="{{ old('state') }}" required
                                class="w-full bg-gray-700 border-gray-600 rounded-lg text-white px-4 py-3 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="text-sm text-gray-400 block mb-2">Postal Code *</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code') }}" required
                                class="w-full bg-gray-700 border-gray-600 rounded-lg text-white px-4 py-3 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="text-sm text-gray-400 block mb-2">Country *</label>
                            <input type="text" name="country" value="{{ old('country') }}" required
                                class="w-full bg-gray-700 border-gray-600 rounded-lg text-white px-4 py-3 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-sm text-gray-400 block mb-2">Phone Number *</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required
                                class="w-full bg-gray-700 border-gray-600 rounded-lg text-white px-4 py-3 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>

                    <button type="submit" class="w-full mt-8 bg-gradient-to-r from-green-500 to-emerald-600 text-white py-4 rounded-xl font-semibold text-lg hover:from-green-600 hover:to-emerald-700 transition-all">
                        Place Order - ${{ number_format($total, 2) }}
                    </button>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-gray-800 rounded-2xl p-6 sticky top-24">
                    <h2 class="text-xl font-semibold text-white mb-6">Order Summary</h2>
                    
                    <div class="space-y-4 mb-6">
                        @foreach($cart->items as $item)
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 bg-gradient-to-br from-gray-700 to-gray-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <span class="text-2xl">📦</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-white text-sm font-medium truncate">{{ $item->variant->product->name }}</h4>
                                <p class="text-gray-400 text-xs">Qty: {{ $item->quantity }}</p>
                            </div>
                            <span class="text-white font-medium">${{ number_format($item->variant->price * $item->quantity, 2) }}</span>
                        </div>
                        @endforeach
                    </div>

                    <div class="border-t border-gray-700 pt-4 space-y-3">
                        <div class="flex justify-between text-gray-400">
                            <span>Subtotal</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-400">
                            <span>Shipping</span>
                            <span class="text-green-400">Free</span>
                        </div>
                        <div class="flex justify-between text-xl font-bold text-white pt-3 border-t border-gray-700">
                            <span>Total</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
