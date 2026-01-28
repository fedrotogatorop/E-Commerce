@extends('storefront.layout')

@section('title', 'Welcome')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-indigo-900 via-purple-900 to-pink-800 overflow-hidden">
    <div class="absolute inset-0 bg-black opacity-30"></div>
    <div class="absolute inset-0">
        <div class="absolute top-20 left-10 w-72 h-72 bg-purple-500 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-pulse"></div>
        <div class="absolute top-40 right-10 w-72 h-72 bg-indigo-500 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-pulse" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-20 left-1/2 w-72 h-72 bg-pink-500 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-pulse" style="animation-delay: 2s;"></div>
    </div>
    <div class="relative max-w-7xl mx-auto py-24 px-4 sm:py-32 lg:px-8">
        <h1 class="text-4xl md:text-6xl font-extrabold text-white text-center mb-6">
            Welcome to <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-pink-400">FedTech Toga</span>
        </h1>
        <p class="text-xl text-gray-300 text-center max-w-2xl mx-auto mb-10">
            Discover amazing products at unbeatable prices. Shop with confidence and enjoy fast delivery.
        </p>
        <div class="flex justify-center space-x-4">
            <a href="{{ route('shop') }}" class="bg-gradient-to-r from-yellow-400 to-orange-500 text-black px-8 py-4 rounded-full font-bold text-lg hover:shadow-lg hover:shadow-yellow-500/50 transition-all transform hover:scale-105">
                Shop Now
            </a>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-16 bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-white text-center mb-12">Shop by Category</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($categories as $category)
            <a href="{{ route('category.show', $category->slug) }}" class="group relative bg-gradient-to-br from-gray-800 to-gray-700 rounded-2xl p-8 text-center hover:from-indigo-600 hover:to-purple-600 transition-all duration-300 transform hover:scale-105">
                <h3 class="text-xl font-semibold text-white">{{ $category->name }}</h3>
                <p class="text-gray-400 text-sm mt-2 group-hover:text-gray-200">{{ $category->products_count ?? 0 }} Products</p>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-16 bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-12">
            <h2 class="text-3xl font-bold text-white">Featured Products</h2>
            <a href="{{ route('shop') }}" class="text-indigo-400 hover:text-indigo-300 font-semibold">View All →</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($featuredProducts as $product)
            <div class="bg-gray-900 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-shadow group">
                <div class="aspect-square bg-gradient-to-br from-gray-700 to-gray-800 flex items-center justify-center">
                    <span class="text-6xl">📦</span>
                </div>
                <div class="p-5">
                    <p class="text-xs text-indigo-400 uppercase tracking-wide mb-1">{{ $product->category->name ?? 'Uncategorized' }}</p>
                    <h3 class="text-lg font-semibold text-white mb-2 group-hover:text-indigo-400 transition">{{ $product->name }}</h3>
                    <div class="flex justify-between items-center">
                        <span class="text-xl font-bold text-green-400">${{ number_format($product->base_price, 2) }}</span>
                        <a href="{{ route('product.show', $product->slug) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700 transition">View</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center p-8">
                <div class="w-16 h-16 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3">Quality Guaranteed</h3>
                <p class="text-gray-400">All products are verified for quality and authenticity.</p>
            </div>
            <div class="text-center p-8">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3">Fast Delivery</h3>
                <p class="text-gray-400">Get your orders delivered quickly and safely.</p>
            </div>
            <div class="text-center p-8">
                <div class="w-16 h-16 bg-gradient-to-br from-purple-400 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3">24/7 Support</h3>
                <p class="text-gray-400">Our support team is always here to help you.</p>
            </div>
        </div>
    </div>
</section>
@endsection
