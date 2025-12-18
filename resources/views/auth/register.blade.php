<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Register</title>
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
                <a href="{{ route('login') }}" class="hover:text-red-400 transition">Sign in</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-6xl">
            <!-- Hero Section -->
            <div class="text-center mb-12">
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-4">
                    Create Your <span class="text-red-500">Account</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto">
                    Join AutoHubs today—save wishlists, track orders, and shop faster.
                </p>
            </div>

            <!-- Register Form Card -->
            <div class="max-w-md mx-auto bg-white/5 backdrop-blur-md border border-gray-700/60 rounded-2xl p-8 shadow-2xl">
                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- Profile Picture -->
                    <div class="mb-6">
                        <x-input-label for="profile_picture" :value="__('Profile Picture')" class="text-gray-200 font-semibold mb-2" />
                        <div class="flex flex-col items-center">
                            <div class="relative mb-4">
                                <img id="profilePreview" src="#" alt="Profile Preview" class="w-32 h-32 rounded-full object-cover border-4 border-gray-700 shadow-lg hidden">
                                <div id="placeholderIcon" class="w-32 h-32 rounded-full bg-black/30 border-4 border-gray-700 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                            </div>
                            <label for="profile_picture" class="cursor-pointer">
                                <input type="file" 
                                       id="profile_picture" 
                                       name="profile_picture" 
                                       accept="image/*"
                                       class="hidden"
                                       onchange="previewImage(this)">
                                <div class="px-6 py-2.5 bg-black/30 border-2 border-gray-700 text-white font-semibold rounded-lg hover:bg-white/5 hover:border-red-500 transition duration-200 cursor-pointer">
                                    Choose Profile Picture
                                </div>
                            </label>
                        </div>
                        <x-input-error :messages="$errors->get('profile_picture')" class="mt-2 text-sm text-red-400" />
                    </div>

                    <!-- Name -->
                    <div class="mb-5">
                        <x-input-label for="name" :value="__('Name')" class="text-gray-200 font-semibold mb-2" />
                        <x-text-input id="name" class="block mt-1 w-full rounded-lg bg-black/30 border border-gray-700 text-white placeholder-gray-400 focus:border-red-500 focus:ring-2 focus:ring-red-500/30 transition"
                                      type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Enter your name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-red-400" />
                    </div>

                    <!-- Email Address -->
                    <div class="mb-5">
                        <x-input-label for="email" :value="__('Email')" class="text-gray-200 font-semibold mb-2" />
                        <x-text-input id="email" class="block mt-1 w-full rounded-lg bg-black/30 border border-gray-700 text-white placeholder-gray-400 focus:border-red-500 focus:ring-2 focus:ring-red-500/30 transition"
                                      type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="Enter your email" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-400" />
                    </div>

                    <!-- Password -->
                    <div class="mb-5">
                        <x-input-label for="password" :value="__('Password')" class="text-gray-200 font-semibold mb-2" />
                        <x-text-input id="password" class="block mt-1 w-full rounded-lg bg-black/30 border border-gray-700 text-white placeholder-gray-400 focus:border-red-500 focus:ring-2 focus:ring-red-500/30 transition"
                                      type="password" name="password" required autocomplete="new-password" placeholder="Enter your password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-400" />
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-6">
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-gray-200 font-semibold mb-2" />
                        <x-text-input id="password_confirmation" class="block mt-1 w-full rounded-lg bg-black/30 border border-gray-700 text-white placeholder-gray-400 focus:border-red-500 focus:ring-2 focus:ring-red-500/30 transition"
                                      type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm your password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-red-400" />
                    </div>

                    <!-- Register Button -->
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200 flex items-center justify-center space-x-2 mb-4 shadow-lg shadow-red-600/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                        <span>{{ __('Register') }}</span>
                    </button>
                </form>

                <!-- Divider -->
                <div class="flex items-center my-6">
                    <hr class="flex-grow border-gray-700/60">
                    <span class="px-4 text-gray-400 text-sm">or</span>
                    <hr class="flex-grow border-gray-700/60">
                </div>

                <!-- Google Register -->
                <a href="{{ route('google-auth') }}"
                    class="flex items-center justify-center w-full py-3 bg-black/30 border-2 border-gray-700 text-white font-semibold rounded-lg hover:bg-white/5 hover:border-red-500 transition duration-200 mb-6">
                    <img src="https://www.svgrepo.com/show/355037/google.svg" 
                         alt="Google" 
                         class="w-5 h-5 mr-3">
                    <span>Continue with Google</span>
                </a>

                <!-- Login Link -->
                <div class="text-center">
                    <p class="text-sm text-gray-400">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-red-400 hover:text-red-300 font-semibold hover:underline transition">
                            {{ __('Log in') }}
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('profilePreview');
            const placeholder = document.getElementById('placeholderIcon');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                }
                
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }
        }
    </script>
</body>
</html>
