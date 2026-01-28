<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#030014]">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'FedTech AI') }}</title>
        <link rel="icon" href="{{ asset('img/ai-logo.jpg') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            [x-cloak] { display: none !important; }
            
            body {
                background-image: 
                    radial-gradient(circle at 15% 50%, rgba(124, 58, 237, 0.15), transparent 40%),
                    radial-gradient(circle at 85% 30%, rgba(6, 182, 212, 0.15), transparent 40%);
                background-attachment: fixed;
            }
        </style>
    </head>
    <body class="h-full font-sans antialiased text-gray-100">
        <div class="min-h-screen flex flex-col items-center justify-center px-4 py-8 sm:px-6 lg:px-8 relative">
            
            <!-- Animated Background Grid -->
            <div class="fixed inset-0 z-0 pointer-events-none" style="background-image: linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px); background-size: 50px 50px; opacity: 0.5;"></div>

            <!-- Main Container -->
            <div class="w-full max-w-[440px] z-10 space-y-8 flex flex-col mt-4 sm:mt-0">
                
                <!-- Logo Section -->
                <div class="flex flex-col items-center justify-center">
                    <a href="/" class="group relative block mb-6">
                        <div class="absolute inset-0 bg-gradient-to-tr from-purple-600 to-blue-500 rounded-full blur-lg opacity-75 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <img src="{{ asset('img/ai-logo.jpg') }}" alt="FedTech AI" class="relative w-20 h-20 rounded-full border-2 border-white/20 shadow-2xl object-cover transform group-hover:scale-105 transition-transform duration-300">
                    </a>
                    <h2 class="text-3xl font-display font-bold text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-400 tracking-tight text-center">
                        FedTech AI
                    </h2>
                    <p class="mt-2 text-sm text-gray-400 text-center uppercase tracking-widest font-medium">Neural Commerce Sytem</p>
                </div>

                <!-- Card Content -->
                <div class="glass-panel rounded-3xl p-8 sm:p-10 shadow-2xl relative overflow-hidden group">
                    <!-- Top Gradient Decoration -->
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-purple-500 to-transparent opacity-75"></div>
                    
                    {{ $slot }}

                </div>

                <!-- Footer Links -->
                <div class="text-center space-y-4">
                     <p class="text-sm text-gray-500">
                        &copy; {{ date('Y') }} FedTech AI.
                    </p>
                     <a href="https://fedrotogatorop.fun/" target="_blank" class="inline-block text-xs text-gray-600 hover:text-purple-400 transition-colors">
                        Created by Fedro Saut Wibisono Togatorop
                    </a>
                </div>
            </div>
        </div>

        <x-ai-chatbot />
    </body>
</html>
