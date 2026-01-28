<x-guest-layout>
    <!-- Header -->
    <div class="mb-8 text-center">
        <h3 class="text-2xl font-bold text-white tracking-tight">Welcome Back</h3>
        <p class="text-sm text-gray-400 mt-2">Sign in to access your dashboard</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <!-- Google Login -->
    <a href="{{ url('/auth/google') }}" 
        class="flex items-center justify-center w-full px-4 py-3 mb-6 bg-white text-gray-800 rounded-xl hover:bg-gray-100 transition-colors duration-200 font-medium text-sm shadow-md ring-1 ring-gray-200/20">
        <svg class="w-5 h-5 mr-3" viewBox="0 0 24 24">
            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
        </svg>
        Continue with Google
    </a>

    <div class="relative flex items-center justify-center mb-6">
        <div class="border-t border-gray-700 w-full absolute"></div>
        <span class="bg-[#0f172a] px-3 text-xs text-gray-500 relative z-10 uppercase tracking-wide">Or Sign In with Email</span>
        <!-- Note: bg color matches glass-panel mostly, but handled via css -->
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div class="space-y-1.5">
            <label for="email" class="block text-xs font-medium text-gray-400 uppercase tracking-wider ml-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="input-field w-full px-4 py-3 rounded-xl sm:text-sm"
                placeholder="name@example.com">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div class="space-y-1.5">
            <label for="password" class="block text-xs font-medium text-gray-400 uppercase tracking-wider ml-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="input-field w-full px-4 py-3 rounded-xl sm:text-sm"
                placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Remember & Forgot -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember" class="rounded bg-gray-800 border-gray-700 text-purple-600 shadow-sm focus:ring-purple-500/50 focus:ring-offset-0">
                <span class="ml-2 text-sm text-gray-400">Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-purple-400 hover:text-purple-300 font-medium transition-colors">
                    Forgot password?
                </a>
            @endif
        </div>

        <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-semibold rounded-xl shadow-lg shadow-purple-900/30 transform transition-all duration-200 hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 focus:ring-offset-gray-900">
            Sign In
        </button>

        <p class="text-center text-sm text-gray-400 pt-4">
            Don't have an account? 
            <a href="{{ route('register') }}" class="text-white hover:text-purple-300 font-semibold transition-colors">Sign up</a>
        </p>
    </form>
</x-guest-layout>
