<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="FedTech AI - The future of e-commerce powered by artificial intelligence">

        <title>FedTech AI - Neural Commerce Platform</title>
        <link rel="icon" href="{{ asset('img/ai-logo.jpg') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:300,400,500,600,700|inter:300,400,500,600,700|jetbrains-mono:400&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            [x-cloak] { display: none !important; }
            
            :root {
                --primary: #7c3aed;
                --primary-light: #a78bfa;
                --secondary: #06b6d4;
                --accent: #f472b6;
                --dark: #030014;
            }

            * { font-family: 'Inter', sans-serif; }
            h1, h2, h3, .font-display { font-family: 'Space Grotesk', sans-serif; }
            .font-mono { font-family: 'JetBrains Mono', monospace; }

            /* Scrollbar */
            ::-webkit-scrollbar { width: 8px; }
            ::-webkit-scrollbar-track { background: var(--dark); }
            ::-webkit-scrollbar-thumb { background: linear-gradient(180deg, var(--primary), var(--secondary)); border-radius: 4px; }

            /* Aurora Background */
            .aurora-bg {
                background: 
                    radial-gradient(ellipse 100% 80% at 50% -30%, rgba(124, 58, 237, 0.25), transparent),
                    radial-gradient(ellipse 80% 50% at 80% 50%, rgba(6, 182, 212, 0.15), transparent),
                    radial-gradient(ellipse 60% 40% at 20% 80%, rgba(244, 114, 182, 0.1), transparent),
                    linear-gradient(180deg, var(--dark) 0%, #0f0a1e 50%, var(--dark) 100%);
            }

            /* Grid Pattern */
            .grid-pattern {
                background-image: 
                    linear-gradient(rgba(124, 58, 237, 0.03) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(124, 58, 237, 0.03) 1px, transparent 1px);
                background-size: 80px 80px;
                mask-image: radial-gradient(ellipse 80% 60% at 50% 50%, black 40%, transparent 100%);
            }

            /* Gradient Text */
            .gradient-text {
                background: linear-gradient(135deg, #fff 0%, var(--primary-light) 50%, var(--secondary) 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .gradient-text-alt {
                background: linear-gradient(135deg, var(--primary-light) 0%, var(--accent) 50%, var(--secondary) 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            /* Glass Card */
            .glass {
                background: rgba(15, 10, 30, 0.6);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(124, 58, 237, 0.15);
            }

            /* Button Styles */
            .btn-primary {
                background: linear-gradient(135deg, var(--primary) 0%, #6366f1 100%);
                position: relative;
                overflow: hidden;
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .btn-primary::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
                transition: left 0.6s ease;
            }
            .btn-primary:hover::before { left: 100%; }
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
                border-color: var(--primary);
                background: rgba(124, 58, 237, 0.1);
                transform: translateY(-4px);
                box-shadow: 0 15px 40px rgba(124, 58, 237, 0.2);
            }

            /* Animations */
            @keyframes float {
                0%, 100% { transform: translateY(0) rotate(0deg); }
                50% { transform: translateY(-30px) rotate(3deg); }
            }
            @keyframes float-reverse {
                0%, 100% { transform: translateY(-30px) rotate(-3deg); }
                50% { transform: translateY(0) rotate(0deg); }
            }
            @keyframes pulse-glow {
                0%, 100% { 
                    box-shadow: 0 0 30px rgba(124, 58, 237, 0.4);
                    transform: scale(1);
                }
                50% { 
                    box-shadow: 0 0 80px rgba(124, 58, 237, 0.8), 0 0 120px rgba(124, 58, 237, 0.4);
                    transform: scale(1.02);
                }
            }
            @keyframes scan {
                0% { transform: translateY(-100%); opacity: 0; }
                50% { opacity: 1; }
                100% { transform: translateY(200%); opacity: 0; }
            }
            @keyframes gradient-shift {
                0%, 100% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
            }
            @keyframes fade-up {
                from { opacity: 0; transform: translateY(60px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes fade-in {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            @keyframes slide-left {
                from { opacity: 0; transform: translateX(-80px); }
                to { opacity: 1; transform: translateX(0); }
            }
            @keyframes slide-right {
                from { opacity: 0; transform: translateX(80px); }
                to { opacity: 1; transform: translateX(0); }
            }
            @keyframes scale-in {
                from { opacity: 0; transform: scale(0.8); }
                to { opacity: 1; transform: scale(1); }
            }
            @keyframes rotate-slow {
                from { transform: rotate(0deg); }
                to { transform: rotate(360deg); }
            }
            @keyframes rotate-reverse {
                from { transform: rotate(360deg); }
                to { transform: rotate(0deg); }
            }
            @keyframes orbit {
                from { transform: rotate(0deg) translateX(180px) rotate(0deg); }
                to { transform: rotate(360deg) translateX(180px) rotate(-360deg); }
            }
            @keyframes orbit-small {
                from { transform: rotate(0deg) translateX(120px) rotate(0deg); }
                to { transform: rotate(-360deg) translateX(120px) rotate(360deg); }
            }
            @keyframes morph {
                0%, 100% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
                50% { border-radius: 30% 60% 70% 40% / 50% 60% 30% 60%; }
            }
            @keyframes typing {
                from { width: 0; }
                to { width: 100%; }
            }
            @keyframes blink {
                50% { border-color: transparent; }
            }
            @keyframes shimmer {
                0% { background-position: -200% 0; }
                100% { background-position: 200% 0; }
            }
            @keyframes bounce-subtle {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-10px); }
            }
            @keyframes particle-rise {
                0% { transform: translateY(100vh) scale(0); opacity: 0; }
                10% { opacity: 1; }
                90% { opacity: 1; }
                100% { transform: translateY(-100vh) scale(1); opacity: 0; }
            }

            .animate-float { animation: float 8s ease-in-out infinite; }
            .animate-float-reverse { animation: float-reverse 9s ease-in-out infinite; }
            .animate-pulse-glow { animation: pulse-glow 4s ease-in-out infinite; }
            .animate-gradient { background-size: 200% 200%; animation: gradient-shift 4s ease infinite; }
            .animate-fade-up { animation: fade-up 1s cubic-bezier(0.4, 0, 0.2, 1) forwards; }
            .animate-fade-in { animation: fade-in 1.2s ease-out forwards; }
            .animate-slide-left { animation: slide-left 1s cubic-bezier(0.4, 0, 0.2, 1) forwards; }
            .animate-slide-right { animation: slide-right 1s cubic-bezier(0.4, 0, 0.2, 1) forwards; }
            .animate-scale-in { animation: scale-in 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards; }
            .animate-rotate-slow { animation: rotate-slow 25s linear infinite; }
            .animate-rotate-reverse { animation: rotate-reverse 30s linear infinite; }
            .animate-morph { animation: morph 10s ease-in-out infinite; }
            .animate-shimmer { background-size: 200% 100%; animation: shimmer 3s linear infinite; }
            .animate-bounce-subtle { animation: bounce-subtle 3s ease-in-out infinite; }

            /* Delay utilities */
            .delay-100 { animation-delay: 0.1s; }
            .delay-200 { animation-delay: 0.2s; }
            .delay-300 { animation-delay: 0.3s; }
            .delay-400 { animation-delay: 0.4s; }
            .delay-500 { animation-delay: 0.5s; }
            .delay-600 { animation-delay: 0.6s; }
            .delay-700 { animation-delay: 0.7s; }
            .delay-800 { animation-delay: 0.8s; }
            .delay-1000 { animation-delay: 1s; }

            /* Glow Effects */
            .glow-purple { box-shadow: 0 0 40px rgba(124, 58, 237, 0.5); }
            .glow-cyan { box-shadow: 0 0 40px rgba(6, 182, 212, 0.5); }
            .glow-pink { box-shadow: 0 0 40px rgba(244, 114, 182, 0.5); }
            .text-glow { text-shadow: 0 0 40px rgba(124, 58, 237, 0.5); }

            /* Stat Card */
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

            /* Feature Card */
            .feature-card {
                background: rgba(15, 10, 30, 0.5);
                border: 1px solid rgba(255, 255, 255, 0.05);
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .feature-card:hover {
                background: rgba(124, 58, 237, 0.1);
                border-color: rgba(124, 58, 237, 0.3);
                transform: translateY(-10px);
            }

            /* Particles */
            .particle {
                position: absolute;
                width: 4px;
                height: 4px;
                background: linear-gradient(135deg, var(--primary-light), var(--secondary));
                border-radius: 50%;
                animation: particle-rise 15s linear infinite;
            }

            /* Orbs */
            .orb {
                position: absolute;
                border-radius: 50%;
                filter: blur(80px);
                opacity: 0.4;
            }
        </style>
    </head>
    <body class="antialiased text-gray-100 overflow-x-hidden">
        <!-- Background -->
        <div class="fixed inset-0 aurora-bg z-0">
            <div class="absolute inset-0 grid-pattern"></div>
            
            <!-- Animated Orbs -->
            <div class="orb w-[600px] h-[600px] bg-purple-600/40 -top-[200px] -left-[200px] animate-float"></div>
            <div class="orb w-[500px] h-[500px] bg-cyan-500/30 -bottom-[150px] -right-[150px] animate-float-reverse"></div>
            <div class="orb w-[400px] h-[400px] bg-pink-500/25 top-[50%] right-[5%] animate-float delay-500"></div>
            <div class="orb w-[300px] h-[300px] bg-indigo-500/20 top-[20%] left-[60%] animate-float-reverse delay-300"></div>
            
            <!-- Particles -->
            <div class="particle" style="left: 10%; animation-delay: 0s;"></div>
            <div class="particle" style="left: 20%; animation-delay: 2s;"></div>
            <div class="particle" style="left: 35%; animation-delay: 4s;"></div>
            <div class="particle" style="left: 50%; animation-delay: 1s;"></div>
            <div class="particle" style="left: 65%; animation-delay: 3s;"></div>
            <div class="particle" style="left: 80%; animation-delay: 5s;"></div>
            <div class="particle" style="left: 90%; animation-delay: 2.5s;"></div>
        </div>

        <div class="relative z-10">
            <!-- Header -->
            <header class="fixed top-0 left-0 right-0 z-50 transition-all duration-300" x-data="{ scrolled: false }" @scroll.window="scrolled = window.scrollY > 50">
                <div :class="scrolled ? 'bg-[#030014]/80 backdrop-blur-xl border-b border-white/5' : 'bg-transparent'" class="transition-all duration-300">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex items-center justify-between h-20">
                            <!-- Logo -->
                            <a href="/" class="flex items-center space-x-3 group">
                                <div class="relative">
                                    <div class="absolute inset-0 bg-purple-500 rounded-full blur-md opacity-50 group-hover:opacity-80 transition-opacity"></div>
                                    <img src="{{ asset('img/ai-logo.jpg') }}" alt="FedTech AI" class="relative w-11 h-11 rounded-full border-2 border-white/30 object-cover">
                                </div>
                                <span class="font-display text-xl font-bold tracking-wide">
                                    <span class="text-white">FEDTECH</span>
                                    <span class="gradient-text-alt"> AI</span>
                                </span>
                            </a>

                            <!-- Navigation -->
                            <nav class="hidden md:flex items-center space-x-8">
                                <a href="#features" class="text-gray-300 hover:text-white transition-colors duration-300">Features</a>
                                <a href="#about" class="text-gray-300 hover:text-white transition-colors duration-300">About</a>
                                <a href="{{ route('shop') }}" class="text-gray-300 hover:text-white transition-colors duration-300">Shop</a>
                            </nav>

                            <!-- Auth Buttons -->
                            <div class="flex items-center space-x-4">
                                @if (Route::has('login'))
                                    @auth
                                        <a href="{{ url('/dashboard') }}" class="btn-primary text-white font-medium px-6 py-2.5 rounded-xl">
                                            Dashboard
                                        </a>
                                    @else
                                        <a href="{{ route('login') }}" class="text-gray-300 hover:text-white transition-colors duration-300 hidden sm:block">
                                            Sign In
                                        </a>
                                        @if (Route::has('register'))
                                            <a href="{{ route('register') }}" class="btn-primary text-white font-medium px-6 py-2.5 rounded-xl">
                                                Get Started
                                            </a>
                                        @endif
                                    @endauth
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Hero Section -->
            <section class="min-h-screen flex items-center justify-center pt-20 pb-20 px-4 relative overflow-hidden">
                <div class="max-w-7xl mx-auto w-full">
                    <div class="grid lg:grid-cols-2 gap-16 items-center">
                        <!-- Left Content -->
                        <div class="text-center lg:text-left space-y-8">
                            <!-- Badge -->
                            <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full glass opacity-0 animate-fade-up" style="animation-delay: 0.2s; animation-fill-mode: forwards;">
                                <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                                <span class="text-sm text-gray-300 font-medium">Neural Commerce Platform v4.0</span>
                            </div>

                            <!-- Main Heading -->
                            <h1 class="font-display text-5xl sm:text-6xl lg:text-7xl font-bold leading-tight opacity-0 animate-slide-left" style="animation-delay: 0.4s; animation-fill-mode: forwards;">
                                <span class="text-white">Shopping</span>
                                <br>
                                <span class="gradient-text text-glow">Reimagined</span>
                                <br>
                                <span class="text-white">By AI</span>
                            </h1>

                            <!-- Subtitle -->
                            <p class="text-xl text-gray-400 max-w-xl mx-auto lg:mx-0 leading-relaxed opacity-0 animate-fade-up" style="animation-delay: 0.6s; animation-fill-mode: forwards;">
                                Experience the next evolution of e-commerce. Our neural decision engine analyzes millions of variables to guide you to your perfect purchase.
                            </p>

                            <!-- CTA Buttons -->
                            <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start opacity-0 animate-fade-up" style="animation-delay: 0.8s; animation-fill-mode: forwards;">
                                <a href="{{ route('shop') }}" class="btn-primary text-white font-semibold px-8 py-4 rounded-2xl text-lg flex items-center justify-center space-x-2">
                                    <span>Explore Shop</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>
                                <a href="#features" class="btn-secondary text-white font-semibold px-8 py-4 rounded-2xl text-lg flex items-center justify-center space-x-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Watch Demo</span>
                                </a>
                            </div>

                            <!-- Stats -->
                            <div class="grid grid-cols-3 gap-6 pt-8 opacity-0 animate-fade-up" style="animation-delay: 1s; animation-fill-mode: forwards;">
                                <div class="text-center lg:text-left">
                                    <div class="text-3xl font-bold text-white font-display">1M+</div>
                                    <div class="text-sm text-gray-500">Happy Users</div>
                                </div>
                                <div class="text-center lg:text-left">
                                    <div class="text-3xl font-bold text-white font-display">99.9%</div>
                                    <div class="text-sm text-gray-500">Uptime</div>
                                </div>
                                <div class="text-center lg:text-left">
                                    <div class="text-3xl font-bold text-white font-display">4.9★</div>
                                    <div class="text-sm text-gray-500">Rating</div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Visual -->
                        <div class="relative hidden lg:flex items-center justify-center h-[600px] opacity-0 animate-scale-in" style="animation-delay: 0.5s; animation-fill-mode: forwards;">
                            <!-- Outer Rings -->
                            <div class="absolute w-[500px] h-[500px] rounded-full border border-dashed border-purple-500/20 animate-rotate-slow"></div>
                            <div class="absolute w-[420px] h-[420px] rounded-full border border-cyan-500/20 animate-rotate-reverse"></div>
                            <div class="absolute w-[340px] h-[340px] rounded-full border-2 border-purple-500/30 animate-[rotate-slow_20s_linear_infinite]"></div>

                            <!-- Main Circle -->
                            <div class="relative w-64 h-64 rounded-full overflow-hidden animate-pulse-glow">
                                <img src="{{ asset('img/ai-logo.jpg') }}" alt="AI Core" class="w-full h-full object-cover">
                                <!-- Scan Line -->
                                <div class="absolute inset-0 overflow-hidden">
                                    <div class="absolute w-full h-10 bg-gradient-to-b from-transparent via-purple-400/40 to-transparent animate-[scan_4s_linear_infinite]"></div>
                                </div>
                                <!-- Overlay -->
                                <div class="absolute inset-0 bg-gradient-to-t from-purple-900/40 to-transparent"></div>
                            </div>

                            <!-- Orbiting Elements -->
                            <div class="absolute w-14 h-14 animate-[orbit_12s_linear_infinite]">
                                <div class="w-full h-full rounded-2xl bg-gradient-to-br from-purple-600 to-indigo-600 flex items-center justify-center shadow-lg glow-purple">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>
                            </div>
                            
                            <div class="absolute w-12 h-12 animate-[orbit-small_8s_linear_infinite]">
                                <div class="w-full h-full rounded-xl bg-gradient-to-br from-cyan-500 to-teal-600 flex items-center justify-center shadow-lg glow-cyan">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            </div>

                            <!-- Floating Cards -->
                            <div class="absolute top-10 right-0 glass p-4 rounded-2xl animate-bounce-subtle shadow-xl">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-xl bg-green-500/20 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-white">AI Ready</div>
                                        <div class="text-xs text-gray-400">Processing: 98%</div>
                                    </div>
                                </div>
                            </div>

                            <div class="absolute bottom-20 -left-10 glass p-4 rounded-2xl animate-float shadow-xl">
                                <div class="text-xs text-gray-400 mb-1 font-mono">NEURAL SCORE</div>
                                <div class="text-2xl font-bold font-display text-white">942<span class="text-sm text-gray-500">/1000</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features Section -->
            <section id="features" class="py-24 px-4 relative">
                <div class="max-w-7xl mx-auto">
                    <!-- Section Header -->
                    <div class="text-center mb-16">
                        <h2 class="font-display text-4xl sm:text-5xl font-bold text-white mb-4">
                            Powered by <span class="gradient-text">Intelligence</span>
                        </h2>
                        <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                            Experience cutting-edge AI technology that transforms your shopping journey
                        </p>
                    </div>

                    <!-- Feature Cards -->
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <!-- Feature 1 -->
                        <div class="feature-card p-8 rounded-3xl group">
                            <div class="w-14 h-14 rounded-2xl bg-purple-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-3">AI Decision Engine</h3>
                            <p class="text-gray-400 leading-relaxed">Our neural network processes millions of data points to recommend the perfect products just for you.</p>
                        </div>

                        <!-- Feature 2 -->
                        <div class="feature-card p-8 rounded-3xl group">
                            <div class="w-14 h-14 rounded-2xl bg-cyan-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-3">Secure Payments</h3>
                            <p class="text-gray-400 leading-relaxed">Military-grade encryption with Midtrans integration ensures your transactions are always protected.</p>
                        </div>

                        <!-- Feature 3 -->
                        <div class="feature-card p-8 rounded-3xl group">
                            <div class="w-14 h-14 rounded-2xl bg-pink-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-3">Lightning Fast</h3>
                            <p class="text-gray-400 leading-relaxed">Optimized performance with sub-second response times for a seamless shopping experience.</p>
                        </div>

                        <!-- Feature 4 -->
                        <div class="feature-card p-8 rounded-3xl group">
                            <div class="w-14 h-14 rounded-2xl bg-green-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-3">Google Sign-In</h3>
                            <p class="text-gray-400 leading-relaxed">One-click authentication with your Google account. No passwords to remember.</p>
                        </div>

                        <!-- Feature 5 -->
                        <div class="feature-card p-8 rounded-3xl group">
                            <div class="w-14 h-14 rounded-2xl bg-yellow-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-3">AI Chat Assistant</h3>
                            <p class="text-gray-400 leading-relaxed">24/7 intelligent chatbot ready to answer questions and help you find what you need.</p>
                        </div>

                        <!-- Feature 6 -->
                        <div class="feature-card p-8 rounded-3xl group">
                            <div class="w-14 h-14 rounded-2xl bg-indigo-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-3">Mobile Optimized</h3>
                            <p class="text-gray-400 leading-relaxed">Fully responsive design that looks stunning on any device, from phone to desktop.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA Section -->
            <section class="py-24 px-4 relative">
                <div class="max-w-4xl mx-auto text-center">
                    <div class="glass p-12 sm:p-16 rounded-3xl relative overflow-hidden">
                        <!-- Glow Effect -->
                        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-1/2 h-1 bg-gradient-to-r from-transparent via-purple-500 to-transparent"></div>
                        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-64 h-64 bg-purple-500/20 rounded-full blur-[100px]"></div>
                        
                        <h2 class="font-display text-4xl sm:text-5xl font-bold text-white mb-6 relative z-10">
                            Ready to Experience the Future?
                        </h2>
                        <p class="text-xl text-gray-400 mb-10 max-w-2xl mx-auto relative z-10">
                            Join thousands of users who have transformed their shopping experience with FedTech AI
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center relative z-10">
                            <a href="{{ route('register') }}" class="btn-primary text-white font-semibold px-10 py-4 rounded-2xl text-lg">
                                Get Started Free
                            </a>
                            <a href="{{ route('shop') }}" class="btn-secondary text-white font-semibold px-10 py-4 rounded-2xl text-lg">
                                Browse Shop
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Footer -->
            <footer class="py-12 px-4 border-t border-white/5">
                <div class="max-w-7xl mx-auto">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                        <!-- Logo -->
                        <a href="/" class="flex items-center space-x-3">
                            <img src="{{ asset('img/ai-logo.jpg') }}" alt="FedTech AI" class="w-10 h-10 rounded-full border border-white/20">
                            <span class="font-display text-lg font-bold">FEDTECH AI</span>
                        </a>

                        <!-- Creator Credit -->
                        <a href="https://fedrotogatorop.fun/" target="_blank" rel="noopener noreferrer" 
                            class="group text-center md:text-right">
                            <p class="text-gray-400 group-hover:text-white transition-colors duration-300">
                                CREATED BY 
                                <span class="font-semibold gradient-text-alt">FEDRO SAUT WIBISONO TOGATOROP</span>
                            </p>
                        </a>
                    </div>
                    
                    <div class="mt-8 pt-8 border-t border-white/5 text-center">
                        <p class="text-sm text-gray-600">
                            © {{ date('Y') }} FedTech AI. All rights reserved. | Laravel v{{ Illuminate\Foundation\Application::VERSION }}
                        </p>
                    </div>
                </div>
            </footer>
        </div>

        <x-ai-chatbot />
    </body>
</html>
