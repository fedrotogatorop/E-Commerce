@extends('storefront.layout')

@section('title', $product->name)

@section('content')
<div class="bg-gray-900 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="text-sm mb-8">
            <ol class="flex items-center space-x-2 text-gray-400">
                <li><a href="{{ route('home') }}" class="hover:text-white">Home</a></li>
                <li>/</li>
                <li><a href="{{ route('shop') }}" class="hover:text-white">Shop</a></li>
                <li>/</li>
                <li class="text-white">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Product Image -->
            <div class="bg-gradient-to-br from-gray-800 to-gray-700 rounded-3xl aspect-square flex items-center justify-center">
                <span class="text-9xl">📦</span>
            </div>

            <!-- Product Info -->
            <div>
                <span class="text-indigo-400 text-sm uppercase tracking-wide">{{ $product->category->name ?? 'Uncategorized' }}</span>
                <h1 class="text-4xl font-bold text-white mt-2 mb-4">{{ $product->name }}</h1>
                
                <div class="flex items-center space-x-4 mb-6">
                    <span class="text-3xl font-bold text-green-400">${{ number_format($product->base_price, 2) }}</span>
                    @if($product->total_stock > 0)
                        <span class="bg-green-500/20 text-green-400 px-3 py-1 rounded-full text-sm">In Stock</span>
                    @else
                        <span class="bg-red-500/20 text-red-400 px-3 py-1 rounded-full text-sm">Out of Stock</span>
                    @endif
                </div>

                <p class="text-gray-300 mb-8 leading-relaxed">{{ $product->description }}</p>

                @if($product->variants->count() > 0)
                <form action="{{ route('cart.add') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Variant Selection -->
                    <div>
                        <label class="text-sm text-gray-400 block mb-3">Select Variant</label>
                        <div class="space-y-3">
                            @foreach($product->variants as $variant)
                            <label class="flex items-center justify-between bg-gray-800 rounded-xl p-4 cursor-pointer hover:bg-gray-750 border-2 border-transparent has-[:checked]:border-indigo-500 transition">
                                <div class="flex items-center">
                                    <input type="radio" name="product_variant_id" value="{{ $variant->id }}" class="mr-4 text-indigo-600 focus:ring-indigo-500" {{ $loop->first ? 'checked' : '' }} {{ $variant->stock < 1 ? 'disabled' : '' }}>
                                    <div>
                                        <span class="text-white font-medium">
                                            @if($variant->attributes)
                                                @foreach($variant->attributes as $key => $value)
                                                    {{ ucfirst($key) }}: {{ $value }}{{ !$loop->last ? ' | ' : '' }}
                                                @endforeach
                                            @else
                                                {{ $variant->sku }}
                                            @endif
                                        </span>
                                        <span class="text-gray-400 text-sm block">{{ $variant->stock }} in stock</span>
                                    </div>
                                </div>
                                <span class="text-green-400 font-semibold">${{ number_format($variant->price, 2) }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Quantity -->
                    <div>
                        <label class="text-sm text-gray-400 block mb-3">Quantity</label>
                        <div class="flex items-center space-x-4">
                            <input type="number" name="quantity" value="1" min="1" 
                                class="w-24 bg-gray-800 border-gray-700 rounded-xl text-white text-center py-3 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-4 rounded-xl font-semibold text-lg hover:from-indigo-700 hover:to-purple-700 transition-all transform hover:scale-[1.02] shadow-lg hover:shadow-indigo-500/25">
                        Add to Cart
                    </button>
                </form>
                @else
                <p class="text-yellow-400">No variants available for this product.</p>
                @endif
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
        <section class="mt-20">
            <h2 class="text-2xl font-bold text-white mb-8">Related Products</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                <div class="bg-gray-800 rounded-2xl overflow-hidden hover:shadow-xl transition group">
                    <div class="aspect-square bg-gradient-to-br from-gray-700 to-gray-600 flex items-center justify-center">
                        <span class="text-5xl">📦</span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-white font-semibold group-hover:text-indigo-400 transition">{{ $related->name }}</h3>
                        <div class="flex justify-between items-center mt-2">
                            <span class="text-green-400 font-bold">${{ number_format($related->base_price, 2) }}</span>
                            <a href="{{ route('product.show', $related->slug) }}" class="text-indigo-400 text-sm hover:underline">View</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif
    </div>
</div>
@endsection
