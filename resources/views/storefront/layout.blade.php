<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'FedTech Toga') }} - @yield('title', 'Home')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-900 text-white">
    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-indigo-600 to-purple-600 shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-white">
                        🛒 FedTech Toga
                    </a>
                    <div class="hidden md:flex ml-10 space-x-8">
                        <a href="{{ route('home') }}" class="text-white hover:text-gray-200 transition">Home</a>
                        <a href="{{ route('shop') }}" class="text-white hover:text-gray-200 transition">Shop</a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('cart.index') }}" class="relative text-white hover:text-gray-200 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="text-white hover:text-gray-200 text-sm">My Orders</a>
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="bg-yellow-500 text-black px-3 py-1 rounded text-sm font-semibold">Admin</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-white hover:text-gray-200 text-sm">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-white hover:text-gray-200 text-sm">Login</a>
                        <a href="{{ route('register') }}" class="bg-white text-indigo-600 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="bg-green-500 text-white px-4 py-3 text-center">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-500 text-white px-4 py-3 text-center">
            {{ session('error') }}
        </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 mt-16">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-semibold text-white mb-4">FedTech Toga</h3>
                    <p class="text-gray-400 text-sm">Your trusted e-commerce destination for quality products.</p>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-white mb-4">Shop</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="{{ route('shop') }}" class="hover:text-white">All Products</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-white mb-4">Account</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="{{ route('cart.index') }}" class="hover:text-white">Cart</a></li>
                        @auth
                            <li><a href="{{ route('orders.index') }}" class="hover:text-white">My Orders</a></li>
                        @endauth
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-white mb-4">Contact</h4>
                    <p class="text-gray-400 text-sm">support@fedtechtoga.com</p>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-gray-700 text-center text-gray-400 text-sm">
                <p>Created by Fedro Saut Wibisono Togatorop 2026</p>
                <p class="mt-1"><a href="https://fedrotogatorop.fun/" class="text-indigo-400 hover:text-indigo-300">fedrotogatorop.fun</a></p>
            </div>
        </div>
    </footer>
</body>
</html>
