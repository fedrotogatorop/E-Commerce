<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-display text-3xl font-bold text-white">
                    Dashboard
                </h2>
                <p class="text-gray-400 mt-1">Welcome back, <span class="text-purple-400">{{ Auth::user()->name }}</span></p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-2 px-4 py-2 glass rounded-xl">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    <span class="text-sm text-gray-300 font-medium">System Online</span>
                </div>
                <div class="text-sm text-gray-400 font-mono">
                    {{ now()->format('D, M d, Y') }}
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 opacity-0 animate-fade-up" style="animation-delay: 0.2s; animation-fill-mode: forwards;">
                <!-- Total Orders -->
                <div class="stat-card p-6 rounded-2xl group">
                    <div class="flex items-start justify-between">
                        <div class="w-12 h-12 rounded-xl bg-purple-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <span class="flex items-center text-green-400 text-sm font-medium">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                            </svg>
                            12%
                        </span>
                    </div>
                    <div class="mt-4">
                        <p class="text-3xl font-bold text-white font-display">248</p>
                        <p class="text-gray-400 text-sm mt-1">Total Orders</p>
                    </div>
                </div>

                <!-- Revenue -->
                <div class="stat-card p-6 rounded-2xl group">
                    <div class="flex items-start justify-between">
                        <div class="w-12 h-12 rounded-xl bg-cyan-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="flex items-center text-green-400 text-sm font-medium">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                            </svg>
                            8%
                        </span>
                    </div>
                    <div class="mt-4">
                        <p class="text-3xl font-bold text-white font-display">Rp 12.4M</p>
                        <p class="text-gray-400 text-sm mt-1">Total Revenue</p>
                    </div>
                </div>

                <!-- Customers -->
                <div class="stat-card p-6 rounded-2xl group">
                    <div class="flex items-start justify-between">
                        <div class="w-12 h-12 rounded-xl bg-pink-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <span class="flex items-center text-green-400 text-sm font-medium">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                            </svg>
                            24%
                        </span>
                    </div>
                    <div class="mt-4">
                        <p class="text-3xl font-bold text-white font-display">1,847</p>
                        <p class="text-gray-400 text-sm mt-1">Customers</p>
                    </div>
                </div>

                <!-- Avg. Rating -->
                <div class="stat-card p-6 rounded-2xl group">
                    <div class="flex items-start justify-between">
                        <div class="w-12 h-12 rounded-xl bg-yellow-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                            </svg>
                        </div>
                        <span class="flex items-center text-red-400 text-sm font-medium">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                            </svg>
                            2%
                        </span>
                    </div>
                    <div class="mt-4">
                        <p class="text-3xl font-bold text-white font-display">4.8</p>
                        <p class="text-gray-400 text-sm mt-1">Avg. Rating</p>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Welcome Card -->
                <div class="lg:col-span-2 glass rounded-3xl p-8 relative overflow-hidden opacity-0 animate-slide-left" style="animation-delay: 0.3s; animation-fill-mode: forwards;">
                    <!-- Glow -->
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-3/4 h-1 bg-gradient-to-r from-transparent via-purple-500 to-transparent"></div>
                    <div class="absolute -top-20 -right-20 w-40 h-40 bg-purple-500/20 rounded-full blur-[80px]"></div>
                    
                    <div class="relative z-10">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="text-2xl font-bold text-white font-display mb-2">Welcome to FedTech AI</h3>
                                <p class="text-gray-400 max-w-lg">
                                    Your intelligent e-commerce companion. Manage your orders, track revenue, and let our AI assist you in making the best decisions.
                                </p>
                            </div>
                            <div class="hidden sm:block">
                                <div class="w-20 h-20 rounded-2xl overflow-hidden border-2 border-purple-500/30 animate-pulse">
                                    <img src="{{ asset('img/ai-logo.jpg') }}" alt="AI" class="w-full h-full object-cover">
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-4 mt-8">
                            <a href="{{ route('shop') }}" class="btn-primary text-white font-medium px-6 py-3 rounded-xl flex items-center space-x-2">
                                <span>Browse Shop</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="btn-secondary text-white font-medium px-6 py-3 rounded-xl">
                                Profile Settings
                            </a>
                        </div>
                    </div>
                </div>

                <!-- AI Status Card -->
                <div class="glass rounded-3xl p-8 opacity-0 animate-slide-right" style="animation-delay: 0.4s; animation-fill-mode: forwards;">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold text-white">AI Status</h3>
                        <span class="flex items-center space-x-2 text-green-400 text-sm">
                            <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                            <span>Active</span>
                        </span>
                    </div>

                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400 text-sm">Neural Processing</span>
                            <span class="text-white font-medium">98%</span>
                        </div>
                        <div class="w-full h-2 bg-gray-800 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-purple-500 to-cyan-500 rounded-full" style="width: 98%"></div>
                        </div>

                        <div class="flex justify-between items-center mt-4">
                            <span class="text-gray-400 text-sm">Decision Engine</span>
                            <span class="text-white font-medium">94%</span>
                        </div>
                        <div class="w-full h-2 bg-gray-800 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-cyan-500 to-teal-500 rounded-full" style="width: 94%"></div>
                        </div>

                        <div class="flex justify-between items-center mt-4">
                            <span class="text-gray-400 text-sm">Data Analysis</span>
                            <span class="text-white font-medium">87%</span>
                        </div>
                        <div class="w-full h-2 bg-gray-800 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-pink-500 to-purple-500 rounded-full" style="width: 87%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions & Recent Activity -->
            <div class="grid lg:grid-cols-2 gap-8">
                <!-- Quick Actions -->
                <div class="glass rounded-3xl p-8 opacity-0 animate-fade-up" style="animation-delay: 0.5s; animation-fill-mode: forwards;">
                    <h3 class="text-lg font-semibold text-white mb-6 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        Quick Actions
                    </h3>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <a href="{{ route('shop') }}" class="group p-4 rounded-2xl bg-gray-800/30 hover:bg-purple-500/10 border border-transparent hover:border-purple-500/30 transition-all duration-300 text-center">
                            <div class="w-12 h-12 mx-auto rounded-xl bg-purple-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <p class="text-sm text-gray-300 mt-3">Shop</p>
                        </a>

                        <a href="{{ route('orders.index') }}" class="group p-4 rounded-2xl bg-gray-800/30 hover:bg-cyan-500/10 border border-transparent hover:border-cyan-500/30 transition-all duration-300 text-center">
                            <div class="w-12 h-12 mx-auto rounded-xl bg-cyan-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <p class="text-sm text-gray-300 mt-3">My Orders</p>
                        </a>

                        <a href="{{ route('cart.index') }}" class="group p-4 rounded-2xl bg-gray-800/30 hover:bg-pink-500/10 border border-transparent hover:border-pink-500/30 transition-all duration-300 text-center">
                            <div class="w-12 h-12 mx-auto rounded-xl bg-pink-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                            <p class="text-sm text-gray-300 mt-3">Cart</p>
                        </a>

                        <a href="{{ route('profile.edit') }}" class="group p-4 rounded-2xl bg-gray-800/30 hover:bg-green-500/10 border border-transparent hover:border-green-500/30 transition-all duration-300 text-center">
                            <div class="w-12 h-12 mx-auto rounded-xl bg-green-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <p class="text-sm text-gray-300 mt-3">Settings</p>
                        </a>

                        <a href="#" onclick="event.preventDefault(); document.querySelector('[x-data]').__x.$data.open = true;" class="group p-4 rounded-2xl bg-gray-800/30 hover:bg-yellow-500/10 border border-transparent hover:border-yellow-500/30 transition-all duration-300 text-center col-span-2 sm:col-span-1">
                            <div class="w-12 h-12 mx-auto rounded-xl bg-yellow-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                </svg>
                            </div>
                            <p class="text-sm text-gray-300 mt-3">Ask AI</p>
                        </a>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="glass rounded-3xl p-8 opacity-0 animate-fade-up" style="animation-delay: 0.6s; animation-fill-mode: forwards;">
                    <h3 class="text-lg font-semibold text-white mb-6 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-cyan-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Recent Activity
                    </h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-start space-x-4 p-4 rounded-2xl hover:bg-gray-800/30 transition-colors duration-300">
                            <div class="w-10 h-10 rounded-xl bg-green-500/20 flex items-center justify-center flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-white font-medium">Account created successfully</p>
                                <p class="text-gray-500 text-sm truncate">Welcome to FedTech AI</p>
                            </div>
                            <span class="text-xs text-gray-500">Just now</span>
                        </div>

                        <div class="flex items-start space-x-4 p-4 rounded-2xl hover:bg-gray-800/30 transition-colors duration-300">
                            <div class="w-10 h-10 rounded-xl bg-purple-500/20 flex items-center justify-center flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-white font-medium">Logged in</p>
                                <p class="text-gray-500 text-sm truncate">Session started</p>
                            </div>
                            <span class="text-xs text-gray-500">2 min ago</span>
                        </div>

                        <div class="flex items-start space-x-4 p-4 rounded-2xl hover:bg-gray-800/30 transition-colors duration-300">
                            <div class="w-10 h-10 rounded-xl bg-cyan-500/20 flex items-center justify-center flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-white font-medium">AI System Initialized</p>
                                <p class="text-gray-500 text-sm truncate">Neural network ready</p>
                            </div>
                            <span class="text-xs text-gray-500">5 min ago</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>
        .stat-card {
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.1) 0%, rgba(6, 182, 212, 0.05) 100%);
            border: 1px solid rgba(124, 58, 237, 0.2);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .stat-card:hover {
            border-color: rgba(124, 58, 237, 0.5);
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(124, 58, 237, 0.2);
        }
        .glass {
            background: rgba(15, 10, 30, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(124, 58, 237, 0.15);
        }
        .btn-primary {
            background: linear-gradient(135deg, #7c3aed 0%, #6366f1 100%);
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .btn-primary:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 25px 50px rgba(124, 58, 237, 0.4);
        }
        .btn-secondary {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.2);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .btn-secondary:hover {
            border-color: #7c3aed;
            background: rgba(124, 58, 237, 0.1);
            transform: translateY(-4px);
        }
        @keyframes fade-up {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slide-left {
            from { opacity: 0; transform: translateX(-60px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes slide-right {
            from { opacity: 0; transform: translateX(60px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .animate-fade-up { animation: fade-up 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards; }
        .animate-slide-left { animation: slide-left 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards; }
        .animate-slide-right { animation: slide-right 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards; }
    </style>
</x-app-layout>
