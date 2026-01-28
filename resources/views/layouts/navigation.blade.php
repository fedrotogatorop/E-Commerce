<nav x-data="{ open: false }" class="glass-nav sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                    <div class="relative">
                        <div class="absolute inset-0 bg-purple-500 rounded-full blur-md opacity-50 group-hover:opacity-80 transition-opacity"></div>
                        <img src="{{ asset('img/ai-logo.jpg') }}" alt="FedTech AI" class="relative w-10 h-10 rounded-full border-2 border-white/30 object-cover">
                    </div>
                    <span class="hidden sm:inline font-display text-lg font-bold">
                        <span class="text-white">FEDTECH</span>
                        <span class="gradient-text"> AI</span>
                    </span>
                </a>

                <!-- Navigation Links -->
                <div class="hidden sm:flex sm:items-center sm:ml-10 space-x-1">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-300 {{ request()->routeIs('dashboard') ? 'text-white bg-purple-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('shop') }}" class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-300 {{ request()->routeIs('shop') ? 'text-white bg-purple-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        Shop
                    </a>
                    <a href="{{ route('orders.index') }}" class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-300 {{ request()->routeIs('orders.*') ? 'text-white bg-purple-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        My Orders
                    </a>
                    <a href="{{ route('cart.index') }}" class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-300 flex items-center {{ request()->routeIs('cart.*') ? 'text-white bg-purple-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Cart
                    </a>
                </div>
            </div>

            <!-- User Dropdown -->
            <div class="hidden sm:flex sm:items-center">
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="flex items-center space-x-3 px-4 py-2 rounded-xl hover:bg-white/5 transition-all duration-300 group">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center text-white font-semibold text-sm shadow-lg shadow-purple-500/30">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <div class="text-left hidden lg:block">
                            <p class="text-sm font-medium text-white">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 truncate max-w-[120px]">{{ Auth::user()->email }}</p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 transition-transform duration-300" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95 -translate-y-2" x-transition:enter-end="opacity-100 scale-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                        class="absolute right-0 mt-3 w-64 glass rounded-2xl shadow-2xl shadow-purple-900/20 overflow-hidden origin-top-right" style="display: none;">
                        
                        <!-- User Info -->
                        <div class="px-5 py-4 border-b border-white/5">
                            <p class="text-sm font-medium text-white">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                        </div>

                        <!-- Links -->
                        <div class="py-2">
                            <a href="{{ route('profile.edit') }}" class="flex items-center px-5 py-3 text-sm text-gray-300 hover:text-white hover:bg-white/5 transition-colors duration-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Profile Settings
                            </a>
                            <a href="{{ route('orders.index') }}" class="flex items-center px-5 py-3 text-sm text-gray-300 hover:text-white hover:bg-white/5 transition-colors duration-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                My Orders
                            </a>
                        </div>

                        <!-- Logout -->
                        <div class="border-t border-white/5 py-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center w-full px-5 py-3 text-sm text-red-400 hover:text-red-300 hover:bg-red-500/10 transition-colors duration-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu Button -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open" class="p-2 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-colors duration-300">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden border-t border-white/5">
        <div class="px-4 py-4 space-y-2">
            <a href="{{ route('dashboard') }}" class="block px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('dashboard') ? 'text-white bg-purple-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                Dashboard
            </a>
            <a href="{{ route('shop') }}" class="block px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('shop') ? 'text-white bg-purple-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                Shop
            </a>
            <a href="{{ route('orders.index') }}" class="block px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('orders.*') ? 'text-white bg-purple-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                My Orders
            </a>
            <a href="{{ route('cart.index') }}" class="block px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('cart.*') ? 'text-white bg-purple-500/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                Cart
            </a>
        </div>

        <!-- Mobile User Info -->
        <div class="px-4 py-4 border-t border-white/5">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center text-white font-semibold shadow-lg shadow-purple-500/30">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
                <div>
                    <p class="text-sm font-medium text-white">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                </div>
            </div>
            <div class="space-y-2">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-400 hover:text-white hover:bg-white/5">
                    Profile Settings
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-3 rounded-xl text-sm text-red-400 hover:text-red-300 hover:bg-red-500/10">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<style>
    .glass-nav {
        background: rgba(3, 0, 20, 0.8);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(124, 58, 237, 0.1);
    }
    .glass {
        background: rgba(15, 10, 30, 0.9);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(124, 58, 237, 0.2);
    }
    .gradient-text {
        background: linear-gradient(135deg, #a78bfa 0%, #06b6d4 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>
