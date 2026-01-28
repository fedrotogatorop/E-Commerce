@extends('storefront.layout')

@section('title', $category->name)

@section('content')
<div class="bg-gray-900 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-sm mb-6">
            <ol class="flex items-center space-x-2 text-gray-400">
                <li><a href="{{ route('home') }}" class="hover:text-white">Home</a></li>
                <li>/</li>
                <li><a href="{{ route('shop') }}" class="hover:text-white">Shop</a></li>
                <li>/</li>
                <li class="text-white">{{ $category->name }}</li>
            </ol>
        </nav>

        <h1 class="text-4xl font-bold text-white mb-8">{{ $category->name }}</h1>

        @if($products->isEmpty())
            <div class="text-center py-20 bg-gray-800 rounded-2xl">
                <span class="text-8xl">📭</span>
                <h2 class="text-2xl font-semibold text-white mt-6">No products in this category</h2>
                <p class="text-gray-400 mt-2 mb-8">Check back later for new arrivals.</p>
                <a href="{{ route('shop') }}" class="inline-block bg-indigo-600 text-white px-8 py-3 rounded-xl font-semibold hover:bg-indigo-700 transition">
                    Browse All Products
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                <div class="bg-gray-800 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all group transform hover:-translate-y-1">
                    <div class="aspect-square bg-gradient-to-br from-gray-700 to-gray-600 flex items-center justify-center">
                        <span class="text-6xl group-hover:scale-110 transition-transform">📦</span>
                    </div>
                    <div class="p-5">
                        <h3 class="text-lg font-semibold text-white mb-2 group-hover:text-indigo-400 transition">{{ $product->name }}</h3>
                        <div class="flex justify-between items-center">
                            <span class="text-xl font-bold text-green-400">${{ number_format($product->base_price, 2) }}</span>
                            <a href="{{ route('product.show', $product->slug) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700 transition">
                                View
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
