<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Login</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gradient-to-br from-gray-900 via-gray-950 to-black min-h-screen">
    <!-- Header Navigation -->
    <nav class="bg-gray-900/80 backdrop-blur-md border-b border-gray-800 px-6 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span class="text-2xl font-extrabold text-white flex items-center gap-2">
                    <span class="text-3xl">🚗</span>
                    <span>AutoHubs</span>
                </span>
            </div>
            <div class="flex items-center space-x-6 text-white">
                <a href="{{ url('/') }}" class="hover:text-red-400 transition">Home</a>
                <a href="{{ route('register') }}" class="hover:text-red-400 transition">Register</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-6xl">
            <!-- Hero Section -->
            <div class="text-center mb-12">
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-4">
                    Welcome <span class="text-red-500">Back</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto">
                    Sign in to access your AutoHubs account and continue shopping for parts.
                </p>
            </div>

            <!-- Login Form Card -->
            <div class="max-w-md mx-auto bg-white/5 backdrop-blur-md border border-gray-700/60 rounded-2xl p-8 shadow-2xl">
                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Address -->
                    <div class="mb-5">
                        <x-input-label for="email" :value="__('Email')" class="text-gray-200 font-semibold mb-2" />
                        <x-text-input id="email"
                            class="block mt-1 w-full rounded-lg bg-black/30 border border-gray-700 text-white placeholder-gray-400 focus:border-red-500 focus:ring-2 focus:ring-red-500/30 transition"
                            type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Enter your email" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-400" />
                    </div>

                    <!-- Password -->
                    <div class="mb-5">
                        <x-input-label for="password" :value="__('Password')" class="text-gray-200 font-semibold mb-2" />
                        <x-text-input id="password"
                            class="block mt-1 w-full rounded-lg bg-black/30 border border-gray-700 text-white placeholder-gray-400 focus:border-red-500 focus:ring-2 focus:ring-red-500/30 transition"
                            type="password" name="password" required autocomplete="current-password" placeholder="Enter your password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-400" />
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <input id="remember_me" type="checkbox"
                                class="rounded border-gray-700 bg-black/30 text-red-500 focus:ring-red-500 focus:ring-2"
                                name="remember">
                            <label for="remember_me" class="ml-2 text-sm text-gray-300">
                                {{ __('Remember me') }}
                            </label>
                        </div>
                        @if (Route::has('password.request'))
                            <a class="text-sm text-red-400 hover:text-red-300 hover:underline transition" href="{{ route('password.request') }}">
                                {{ __('Forgot password?') }}
                            </a>
                        @endif
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200 flex items-center justify-center space-x-2 mb-4 shadow-lg shadow-red-600/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                        </svg>
                        <span>{{ __('Log in') }}</span>
                    </button>
                </form>

                <!-- Divider -->
                <div class="flex items-center my-6">
                    <hr class="flex-grow border-gray-700/60">
                    <span class="px-4 text-gray-400 text-sm">or</span>
                    <hr class="flex-grow border-gray-700/60">
                </div>

                <!-- Google Login -->
                <a href="{{ route('google-auth') }}"
                    class="flex items-center justify-center w-full py-3 bg-black/30 border-2 border-gray-700 text-white font-semibold rounded-lg hover:bg-white/5 hover:border-red-500 transition duration-200 mb-6">
                    <img src="https://www.svgrepo.com/show/355037/google.svg" 
                         alt="Google" 
                         class="w-5 h-5 mr-3">
                    <span>Continue with Google</span>
                </a>

                <!-- Register Link -->
                <div class="text-center">
                    <p class="text-sm text-gray-400">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="text-red-400 hover:text-red-300 font-semibold hover:underline transition">
                            {{ __('Register') }}
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
