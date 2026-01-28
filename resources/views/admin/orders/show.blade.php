<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Order #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}
            </h2>
            <a href="{{ route('admin.orders.index') }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">← Back to Orders</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Order Details -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Order Items -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Order Items</h3>
                            <div class="space-y-4">
                                @foreach($order->items as $item)
                                <div class="flex justify-between items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <div>
                                        <h4 class="font-medium text-gray-900 dark:text-gray-100">{{ $item->product_name }}</h4>
                                        @if($item->variant_attributes)
                                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                                @foreach($item->variant_attributes as $key => $value)
                                                    {{ ucfirst($key) }}: {{ $value }}{{ !$loop->last ? ', ' : '' }}
                                                @endforeach
                                            </p>
                                        @endif
                                        <p class="text-sm text-gray-500 dark:text-gray-400">${{ number_format($item->price, 2) }} x {{ $item->quantity }}</p>
                                    </div>
                                    <span class="font-semibold text-gray-900 dark:text-gray-100">${{ number_format($item->price * $item->quantity, 2) }}</span>
                                </div>
                                @endforeach
                            </div>
                            <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                                <div class="flex justify-between text-xl font-bold">
                                    <span class="text-gray-900 dark:text-gray-100">Total</span>
                                    <span class="text-green-600">${{ number_format($order->total_amount, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Address -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Shipping Address</h3>
                            <p class="text-gray-600 dark:text-gray-400">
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

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Customer Info -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Customer</h3>
                            <p class="text-gray-600 dark:text-gray-400">
                                <strong>{{ $order->user->name }}</strong><br>
                                {{ $order->user->email }}
                            </p>
                        </div>
                    </div>

                    <!-- Update Status -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Update Status</h3>
                            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white mb-4">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                                    Update Status
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Order Info -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Order Info</h3>
                            <dl class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <dt class="text-gray-500 dark:text-gray-400">Order Date</dt>
                                    <dd class="text-gray-900 dark:text-gray-100">{{ $order->created_at->format('M d, Y H:i') }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-gray-500 dark:text-gray-400">Payment Status</dt>
                                    <dd class="text-gray-900 dark:text-gray-100">{{ ucfirst($order->payment_status) }}</dd>
                                </div>
                                @if($order->shipping_tracking_number)
                                <div class="flex justify-between">
                                    <dt class="text-gray-500 dark:text-gray-400">Tracking #</dt>
                                    <dd class="text-gray-900 dark:text-gray-100">{{ $order->shipping_tracking_number }}</dd>
                                </div>
                                @endif
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
