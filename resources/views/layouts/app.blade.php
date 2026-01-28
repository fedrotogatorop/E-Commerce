<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'FedTech AI') }}</title>
        <link rel="icon" href="{{ asset('img/ai-logo.jpg') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:300,400,500,600,700|inter:300,400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            [x-cloak] { display: none !important; }
            
            :root {
                --primary: #7c3aed;
                --primary-light: #a78bfa;
                --secondary: #06b6d4;
                --dark: #030014;
            }

            * { font-family: 'Inter', sans-serif; }
            h1, h2, h3, .font-display { font-family: 'Space Grotesk', sans-serif; }

            /* Scrollbar */
            ::-webkit-scrollbar { width: 6px; }
            ::-webkit-scrollbar-track { background: var(--dark); }
            ::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 3px; }

            /* Aurora Background */
            .aurora-bg {
                background: 
                    radial-gradient(ellipse 80% 50% at 50% -20%, rgba(124, 58, 237, 0.2), transparent),
                    radial-gradient(ellipse 60% 40% at 80% 50%, rgba(6, 182, 212, 0.1), transparent),
                    linear-gradient(180deg, var(--dark) 0%, #0f0a1e 50%, var(--dark) 100%);
            }

            /* Grid Pattern */
            .grid-pattern {
                background-image: 
                    linear-gradient(rgba(124, 58, 237, 0.02) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(124, 58, 237, 0.02) 1px, transparent 1px);
                background-size: 60px 60px;
            }

            /* Glass */
            .glass {
                background: rgba(15, 10, 30, 0.6);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(124, 58, 237, 0.15);
            }
            .glass-nav {
                background: rgba(3, 0, 20, 0.8);
                backdrop-filter: blur(20px);
                border-bottom: 1px solid rgba(124, 58, 237, 0.1);
            }

            /* Gradient Text */
            .gradient-text {
                background: linear-gradient(135deg, var(--primary-light) 0%, var(--secondary) 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            /* Orb */
            .orb {
                position: absolute;
                border-radius: 50%;
                filter: blur(80px);
                opacity: 0.3;
            }

            /* Animations */
            @keyframes float {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-20px); }
            }
            .animate-float { animation: float 8s ease-in-out infinite; }
        </style>
    </head>
    <body class="antialiased text-gray-100 overflow-x-hidden">
        <!-- Background -->
        <div class="fixed inset-0 aurora-bg z-0">
            <div class="absolute inset-0 grid-pattern"></div>
            
            <!-- Animated Orbs -->
            <div class="orb w-[400px] h-[400px] bg-purple-600/40 -top-[100px] -left-[100px] animate-float"></div>
            <div class="orb w-[300px] h-[300px] bg-cyan-500/30 -bottom-[100px] -right-[100px] animate-float" style="animation-delay: 2s;"></div>
        </div>

        <div class="relative z-10 min-h-screen flex flex-col">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="glass-nav">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-1">
                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="py-8 px-4 border-t border-white/5">
                <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="flex items-center space-x-3">
                        <img src="{{ asset('img/ai-logo.jpg') }}" alt="FedTech AI" class="w-8 h-8 rounded-full border border-white/20">
                        <span class="font-display text-sm font-semibold">FEDTECH AI</span>
                    </div>
                    <a href="https://fedrotogatorop.fun/" target="_blank" rel="noopener noreferrer" class="group text-sm text-gray-400 hover:text-white transition-colors">
                        CREATED BY <span class="font-semibold gradient-text">FEDRO SAUT WIBISONO TOGATOROP</span>
                    </a>
                </div>
            </footer>
        </div>

        <x-ai-chatbot />
    </body>
</html>
