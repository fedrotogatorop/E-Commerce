@extends('storefront.layout')

@section('title', 'Shop')

@section('content')
<div class="bg-gray-900 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Filters Sidebar -->
            <aside class="lg:w-64 flex-shrink-0">
                <div class="bg-gray-800 rounded-2xl p-6 sticky top-24">
                    <h3 class="text-lg font-semibold text-white mb-4">Filters</h3>
                    <form action="{{ route('shop') }}" method="GET">
                        <!-- Search -->
                        <div class="mb-6">
                            <label class="text-sm text-gray-400 block mb-2">Search</label>
                            <input type="text" name="search" value="{{ request('search') }}" 
                                placeholder="Search products..." 
                                class="w-full bg-gray-700 border-gray-600 rounded-lg text-white px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <!-- Categories -->
                        <div class="mb-6">
                            <label class="text-sm text-gray-400 block mb-2">Category</label>
                            <select name="category" class="w-full bg-gray-700 border-gray-600 rounded-lg text-white px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Price Range -->
                        <div class="mb-6">
                            <label class="text-sm text-gray-400 block mb-2">Price Range</label>
                            <div class="flex space-x-2">
                                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" 
                                    class="w-1/2 bg-gray-700 border-gray-600 rounded-lg text-white px-3 py-2 text-sm">
                                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" 
                                    class="w-1/2 bg-gray-700 border-gray-600 rounded-lg text-white px-3 py-2 text-sm">
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
                            Apply Filters
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Products Grid -->
            <div class="flex-1">
                <div class="flex justify-between items-center mb-8">
                    <h1 class="text-3xl font-bold text-white">All Products</h1>
                    <span class="text-gray-400">{{ $products->total() }} products found</span>
                </div>

                @if($products->isEmpty())
                    <div class="text-center py-16">
                        <span class="text-6xl">🔍</span>
                        <h3 class="text-xl text-white mt-4">No products found</h3>
                        <p class="text-gray-400 mt-2">Try adjusting your filters</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($products as $product)
                        <div class="bg-gray-800 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all group transform hover:-translate-y-1">
                            <div class="aspect-square bg-gradient-to-br from-gray-700 to-gray-600 flex items-center justify-center">
                                <span class="text-6xl group-hover:scale-110 transition-transform">📦</span>
                            </div>
                            <div class="p-5">
                                <p class="text-xs text-indigo-400 uppercase tracking-wide mb-1">{{ $product->category->name ?? 'Uncategorized' }}</p>
                                <h3 class="text-lg font-semibold text-white mb-2 group-hover:text-indigo-400 transition">{{ $product->name }}</h3>
                                <p class="text-gray-400 text-sm mb-3 line-clamp-2">{{ Str::limit($product->description, 80) }}</p>
                                <div class="flex justify-between items-center">
                                    <span class="text-xl font-bold text-green-400">${{ number_format($product->base_price, 2) }}</span>
                                    <a href="{{ route('product.show', $product->slug) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700 transition">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-12">
                        {{ $products->withQueryString()->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
