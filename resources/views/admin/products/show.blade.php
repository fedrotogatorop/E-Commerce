<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $product->name }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('admin.products.edit', $product) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Edit</a>
                <a href="{{ route('admin.products.index') }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">← Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Product Details -->
                <div class="lg:col-span-2 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Product Details</h3>
                        
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Category</dt>
                                <dd class="text-gray-900 dark:text-gray-100">{{ $product->category->name ?? 'N/A' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Base Price</dt>
                                <dd class="text-gray-900 dark:text-gray-100">${{ number_format($product->base_price, 2) }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Status</dt>
                                <dd>
                                    <span class="px-2 py-1 rounded text-sm {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Total Stock</dt>
                                <dd class="text-gray-900 dark:text-gray-100">{{ $product->total_stock }}</dd>
                            </div>
                            <div class="md:col-span-2">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Description</dt>
                                <dd class="text-gray-900 dark:text-gray-100">{{ $product->description ?: 'No description' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Variants -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Variants ({{ $product->variants->count() }})</h3>
                        
                        @if($product->variants->count() > 0)
                            <div class="space-y-4">
                                @foreach($product->variants as $variant)
                                <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <p class="font-medium text-gray-900 dark:text-gray-100">{{ $variant->sku }}</p>
                                            @if($variant->attributes)
                                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                                    @foreach($variant->attributes as $key => $value)
                                                        {{ ucfirst($key) }}: {{ $value }}{{ !$loop->last ? ', ' : '' }}
                                                    @endforeach
                                                </p>
                                            @endif
                                        </div>
                                        <span class="text-green-600 font-semibold">${{ number_format($variant->price, 2) }}</span>
                                    </div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Stock: {{ $variant->stock }}</p>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 dark:text-gray-400">No variants added yet.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
