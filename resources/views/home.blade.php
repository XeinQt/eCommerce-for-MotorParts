<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AutoHubs - Car & Motorcycle Parts & Accessories</title>

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Nunito', sans-serif;
        }
    </style>
</head>
<body class="antialiased">

<div class="min-h-screen bg-gradient-to-b from-gray-100 via-white to-gray-50 font-sans relative">

    <!-- TOP NAVBAR -->
    <nav class="fixed top-0 w-full z-50 bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 backdrop-blur-md shadow-lg border-b border-gray-700">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
            <!-- Logo -->
            <a href="{{ url('/') }}" class="text-2xl font-extrabold text-white hover:text-red-500 transition transform hover:scale-105 flex items-center space-x-2">
                <span class="text-3xl">🚗</span>
                <span>AutoHubs</span>
            </a>

            <!-- Navigation Links -->
            <div class="hidden md:flex space-x-8 text-gray-200 font-medium">
                <a href="#home" class="hover:text-red-500 transition">Home</a>
                <a href="#menu" class="hover:text-red-500 transition">Products</a>
                <a href="#about" class="hover:text-red-500 transition">About</a>
                <a href="#contact" class="hover:text-red-500 transition">Contact</a>

                @guest
                    <a href="{{ route('login') }}" class="hover:text-red-500 transition">Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="hover:text-red-500 transition">Register</a>
                    @endif
                @else
                    <!-- User Dropdown -->
                    <div class="relative">
                        <button id="user-menu-button" class="flex items-center space-x-1 px-3 py-2 rounded-lg hover:bg-gray-700 transition duration-200">
                            <span class="text-white font-medium">{{ Auth::user()?->name ?? 'User' }}</span>
                            <svg class="w-4 h-4 text-green-700 transition-transform duration-200" id="dropdown-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="user-dropdown" class="absolute right-0 mt-2 w-56 bg-gray-800 rounded-xl shadow-2xl border border-gray-700 hidden overflow-hidden backdrop-blur-sm">
                            @if(Auth::user()?->isAdmin())
                                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-gray-200 hover:bg-gradient-to-r hover:from-gray-700 hover:to-gray-600 transition-all duration-200 group border-b border-gray-700">
                                    <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-gray-700 group-hover:bg-red-600 transition-colors duration-200 mr-3">
                                        <svg class="w-5 h-5 text-gray-300 group-hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-semibold text-white group-hover:text-red-400">Go to Dashboard</div>
                                        <div class="text-xs text-gray-400">Access admin panel</div>
                                    </div>
                                    <svg class="w-4 h-4 text-gray-400 group-hover:text-red-500 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            @endif
                            <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-gray-200 hover:bg-gradient-to-r hover:from-gray-700 hover:to-gray-600 transition-all duration-200 group @if(!Auth::user()?->isAdmin()) border-b border-gray-700 @endif">
                                <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-gray-700 group-hover:bg-red-600 transition-colors duration-200 mr-3">
                                    <svg class="w-5 h-5 text-gray-600 group-hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <div class="font-medium">Profile</div>
                                    <div class="text-xs text-gray-500">Manage your account</div>
                                </div>
                            </a>
                            <a href="{{ route('logout') }}" 
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                               class="flex items-center px-4 py-3 text-gray-200 hover:bg-gradient-to-r hover:from-red-900 hover:to-red-800 transition-all duration-200 group">
                                <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-gray-700 group-hover:bg-red-600 transition-colors duration-200 mr-3">
                                    <svg class="w-5 h-5 text-gray-600 group-hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <div class="font-medium">Logout</div>
                                    <div class="text-xs text-gray-500">Sign out of your account</div>
                                </div>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                @csrf
                            </form>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </nav>

    <!-- JS for Dropdown -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const btn = document.getElementById("user-menu-button");
            const dropdown = document.getElementById("user-dropdown");
            const arrow = document.getElementById("dropdown-arrow");

            if (btn) {
                btn.addEventListener("click", (e) => {
                    e.stopPropagation();
                    const isHidden = dropdown.classList.contains("hidden");
                    dropdown.classList.toggle("hidden");
                    if (arrow) {
                        arrow.style.transform = isHidden ? "rotate(180deg)" : "rotate(0deg)";
                    }
                });
            }

            document.addEventListener("click", function (e) {
                if (btn && !btn.contains(e.target) && dropdown && !dropdown.contains(e.target)) {
                    dropdown.classList.add("hidden");
                    if (arrow) {
                        arrow.style.transform = "rotate(0deg)";
                    }
                }
            });
        });
    </script>

    <!-- HERO SECTION -->
    <section id="home" class="relative w-full flex items-center justify-center min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-black">
        <div class="bg-black/50 absolute inset-0"></div>
        <div class="relative z-10 text-center px-6 py-32 text-white">
            <h1 class="text-5xl md:text-6xl font-extrabold mb-4">Premium • Quality • Performance</h1>
            <p class="text-lg md:text-xl max-w-2xl mx-auto mb-6 text-gray-300">
                Your trusted source for car and motorcycle parts & accessories 🚗🏍️ Power your ride with the best!
            </p>
            <a href="#menu" class="inline-block bg-red-600 hover:bg-red-700 text-white font-semibold px-8 py-3 rounded-2xl shadow-lg transform hover:scale-105 transition">Shop Now 🔧</a>
        </div>
    </section>

    <!-- MENU SECTION -->
    <section id="menu" class="py-24 px-6 max-w-7xl mx-auto relative">
        <h2 class="text-3xl font-bold text-center text-gray-900 mb-16">Featured Products ⚡</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            @foreach ([ 
                ['title'=>'Engine Oil & Filters','img'=>'Product 1.jpg','desc'=>'Premium engine oils and high-quality filters for optimal performance.'],
                ['title'=>'Brake Pads & Discs','img'=>'Product 2.jpg','desc'=>'Reliable braking systems for safety and smooth stops.'],
                ['title'=>'LED Headlights','img'=>'Product 3.jpg','desc'=>'Bright, energy-efficient LED lighting solutions.']
            ] as $item)
                <div class="relative group bg-white rounded-3xl shadow-2xl overflow-hidden transform hover:-translate-y-3 hover:shadow-3xl transition duration-500 border border-gray-200">
                    <div class="w-full h-64 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                        <span class="text-6xl">🔧</span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $item['title'] }}</h3>
                        <p class="text-gray-600 text-sm">{{ $item['desc'] }}</p>
                    </div>
                    <div class="absolute top-4 right-4 bg-red-600 text-white px-3 py-1 rounded-full text-xs font-bold">NEW</div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section id="about" class="py-24 px-6 bg-gradient-to-r from-gray-50 via-white to-gray-50 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-6">About AutoHubs</h2>
        <p class="max-w-3xl mx-auto text-gray-700 text-lg leading-relaxed">
            At <span class="font-bold text-red-600">AutoHubs 🚗</span>, we are passionate about providing top-quality automotive and motorcycle parts & accessories.  
            Our products are carefully selected to ensure reliability, performance, and durability.  
            Whether you're maintaining your daily driver or upgrading your ride, we've got you covered! ⚡
        </p>
    </section>

    <!-- CONTACT SECTION -->
    <section id="contact" class="py-24 px-6 text-center bg-gradient-to-br from-gray-800 via-gray-900 to-black text-white">
        <h2 class="text-3xl font-bold mb-4">Need Parts? Contact Us Now 🛠️</h2>
        <p class="mb-6 text-lg text-gray-300">Get premium automotive parts delivered to your doorstep 🚚</p>
        <a href="mailto:orders@autohubs.com" class="bg-red-600 hover:bg-red-700 text-white font-bold px-8 py-3 rounded-2xl shadow-lg transform hover:scale-105 transition">Contact Us 📩</a>
    </section>

</div>
</body>
</html>
