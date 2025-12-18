<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Dashboard - AutoHubs</title>
    <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Nunito', sans-serif;
        }
    </style>
</head>
<body class="antialiased">
<div class="min-h-screen bg-gradient-to-b from-gray-50 via-white to-gray-50">
    <!-- Navigation Bar -->
    <nav class="bg-white shadow-lg sticky top-0 z-50 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <a href="{{ route('user.dashboard') }}" class="flex items-center space-x-3 group">
                    <div class="bg-gradient-to-br from-red-600 to-red-700 p-3 rounded-2xl shadow-lg group-hover:shadow-xl transition-all duration-300 transform group-hover:scale-105">
                        <span class="text-3xl">🚗</span>
                    </div>
                    <div>
                        <h1 class="text-2xl font-extrabold bg-gradient-to-r from-red-600 to-red-700 bg-clip-text text-transparent">AutoHubs</h1>
                        <p class="text-xs text-gray-500 -mt-1">Premium • Quality • Performance</p>
                    </div>
                </a>
                <div class="flex items-center space-x-4">
                    @if(!Auth::user()->isAdmin())
                        <a href="{{ route('user.cart') }}" class="relative flex items-center space-x-2 px-4 py-2.5 rounded-xl hover:bg-gray-50 transition-all duration-200 group">
                            <div class="relative">
                                <svg class="w-6 h-6 text-red-600 group-hover:text-red-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                @if($cartCount > 0)
                                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center shadow-lg">{{ $cartCount }}</span>
                                @endif
                            </div>
                            <span class="font-semibold text-gray-700 group-hover:text-red-700">Cart</span>
                        </a>
                        <a href="{{ route('user.wishlist') }}" class="flex items-center space-x-2 px-4 py-2.5 rounded-xl hover:bg-gray-50 transition-all duration-200 group">
                            <div class="relative">
                                <svg class="w-6 h-6 text-red-500 group-hover:text-red-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                                @if($wishlistCount > 0)
                                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center shadow-lg">{{ $wishlistCount }}</span>
                                @endif
                            </div>
                            <span class="font-semibold text-gray-700 group-hover:text-red-600">Wishlist</span>
                        </a>
                        <a href="{{ route('user.orders') }}" class="flex items-center space-x-2 px-4 py-2.5 rounded-xl hover:bg-gray-50 transition-all duration-200 group">
                            <svg class="w-6 h-6 text-red-600 group-hover:text-red-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <span class="font-semibold text-gray-700 group-hover:text-red-700">Orders</span>
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-red-600 to-red-700 text-white hover:from-red-700 hover:to-red-800 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            <span class="font-semibold">Admin Dashboard</span>
                        </a>
                    @endif
                    <div class="relative ml-2">
                        <button id="user-menu-button" class="flex items-center space-x-2 px-3 py-2 rounded-xl hover:bg-gray-50 transition-all duration-200 group">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-red-600 to-red-700 flex items-center justify-center font-bold text-white shadow-md group-hover:shadow-lg transition-all">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <span class="font-semibold text-gray-700 group-hover:text-red-700">{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 text-gray-500 transition-transform" id="dropdown-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden backdrop-blur-sm">
                            <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-gray-800 hover:bg-gradient-to-r hover:from-gray-50 hover:to-gray-100 transition-all duration-200 group border-b border-gray-100">
                                <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-gray-100 group-hover:bg-red-600 transition-colors duration-200 mr-3">
                                    <svg class="w-5 h-5 text-gray-600 group-hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <div class="font-medium">Profile</div>
                                    <div class="text-xs text-gray-500">Manage your account</div>
                                </div>
                            </a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center px-4 py-3 text-gray-800 hover:bg-gradient-to-r hover:from-red-50 hover:to-red-100 transition-all duration-200 group">
                                    <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-gray-100 group-hover:bg-red-500 transition-colors duration-200 mr-3">
                                        <svg class="w-5 h-5 text-gray-600 group-hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1 text-left">
                                        <div class="font-medium">Logout</div>
                                        <div class="text-xs text-gray-500">Sign out of your account</div>
                                    </div>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative w-full flex items-center justify-center min-h-[70vh] bg-gradient-to-br from-gray-900 via-gray-800 to-black">
        <div class="bg-black/50 absolute inset-0"></div>
        <div class="relative z-10 text-center px-6 py-20 text-white">
            <h1 class="text-5xl md:text-6xl font-extrabold mb-4 drop-shadow-lg">Premium • Quality • Performance</h1>
            <p class="text-lg md:text-xl max-w-2xl mx-auto mb-8 text-gray-300">
                Your trusted source for car and motorcycle parts & accessories 🚗🏍️ Power your ride with the best!
            </p>
            <a href="#products" class="inline-block bg-red-600 hover:bg-red-700 text-white font-bold px-8 py-4 rounded-2xl shadow-xl transform hover:scale-105 transition-all duration-300 text-lg">
                Shop Now 🔧
            </a>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-16 px-6 bg-gradient-to-r from-white via-gray-50 to-gray-100">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-4xl font-bold text-gray-900 mb-6">About AutoHubs</h2>
            <p class="text-gray-700 text-lg leading-relaxed">
                At <span class="font-bold text-red-600">AutoHubs 🚗</span>, we are passionate about providing top-quality automotive and motorcycle parts & accessories.  
                Our products are carefully selected to ensure reliability, performance, and durability.  
                Whether you're maintaining your daily driver or upgrading your ride, we've got you covered! ⚡
            </p>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="py-16 px-6 max-w-7xl mx-auto">
        <div class="text-center mb-8">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Our Products</h2>
            <p class="text-gray-600 text-lg">Discover premium automotive parts and accessories</p>
        </div>

        <!-- Filter and Search Section -->
        <div class="bg-white rounded-2xl shadow-xl border-2 border-gray-200 p-6 mb-8">
            <form method="GET" action="{{ route('user.dashboard') }}" id="filterForm">
                <div class="flex flex-wrap items-end gap-4">
                    <!-- Search Bar -->
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-gray-700 font-bold mb-2 text-xs uppercase tracking-wider">Search</label>
                        <div class="relative">
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}"
                                   placeholder="Search products..."
                                   class="w-full pl-10 pr-4 py-2.5 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all bg-gradient-to-r from-gray-50 to-white text-gray-800 font-medium shadow-inner">
                            <svg class="absolute left-3 top-3 w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div class="min-w-[150px]">
                        <label class="block text-gray-700 font-bold mb-2 text-xs uppercase tracking-wider">Category</label>
                        <div class="relative">
                            <select name="category" class="w-full appearance-none border-2 border-gray-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all bg-gradient-to-r from-gray-50 to-white text-gray-800 font-semibold shadow-inner cursor-pointer hover:border-red-400 text-sm">
                                <option value="all" {{ request('category') == 'all' || !request('category') ? 'selected' : '' }}>All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>{{ $category }}</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Stock Filter -->
                    <div class="min-w-[150px]">
                        <label class="block text-gray-700 font-bold mb-2 text-xs uppercase tracking-wider">Stock Status</label>
                        <div class="relative">
                            <select name="stock" class="w-full appearance-none border-2 border-gray-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all bg-gradient-to-r from-gray-50 to-white text-gray-800 font-semibold shadow-inner cursor-pointer hover:border-red-400 text-sm">
                                <option value="all" {{ request('stock') == 'all' || !request('stock') ? 'selected' : '' }}>All Stock</option>
                                <option value="in_stock" {{ request('stock') == 'in_stock' ? 'selected' : '' }}>✓ In Stock</option>
                                <option value="out_of_stock" {{ request('stock') == 'out_of_stock' ? 'selected' : '' }}>✗ Out of Stock</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Sort by Name -->
                    <div class="min-w-[140px]">
                        <label class="block text-gray-700 font-bold mb-2 text-xs uppercase tracking-wider">Sort by Name</label>
                        <div class="relative">
                            <select name="sort_name" class="w-full appearance-none border-2 border-gray-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all bg-gradient-to-r from-gray-50 to-white text-gray-800 font-semibold shadow-inner cursor-pointer hover:border-red-400 text-sm">
                                <option value="">None</option>
                                <option value="a-z" {{ request('sort_name') == 'a-z' ? 'selected' : '' }}>A → Z</option>
                                <option value="z-a" {{ request('sort_name') == 'z-a' ? 'selected' : '' }}>Z → A</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Min Price -->
                    <div class="min-w-[120px]">
                        <label class="block text-gray-700 font-bold mb-2 text-xs uppercase tracking-wider">Min Price (₱)</label>
                        <input type="number" 
                               name="price_min" 
                               value="{{ request('price_min') }}"
                               step="0.01"
                               min="0"
                               placeholder="0.00"
                               class="w-full border-2 border-gray-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all bg-gradient-to-r from-gray-50 to-white text-gray-800 font-semibold shadow-inner text-sm">
                    </div>

                    <!-- Max Price -->
                    <div class="min-w-[120px]">
                        <label class="block text-gray-700 font-bold mb-2 text-xs uppercase tracking-wider">Max Price (₱)</label>
                        <input type="number" 
                               name="price_max" 
                               value="{{ request('price_max') }}"
                               step="0.01"
                               min="0"
                               placeholder="9999.99"
                               class="w-full border-2 border-gray-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all bg-gradient-to-r from-gray-50 to-white text-gray-800 font-semibold shadow-inner text-sm">
                    </div>

                    <!-- Sort by Price -->
                    <div class="min-w-[140px]">
                        <label class="block text-gray-700 font-bold mb-2 text-xs uppercase tracking-wider">Sort by Price</label>
                        <div class="relative">
                            <select name="sort_price" class="w-full appearance-none border-2 border-gray-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all bg-gradient-to-r from-gray-50 to-white text-gray-800 font-semibold shadow-inner cursor-pointer hover:border-red-400 text-sm">
                                <option value="">None</option>
                                <option value="low-high" {{ request('sort_price') == 'low-high' ? 'selected' : '' }}>Low → High</option>
                                <option value="high-low" {{ request('sort_price') == 'high-low' ? 'selected' : '' }}>High → Low</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-2">
                        <button type="submit" class="bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white px-6 py-2.5 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 flex items-center space-x-2 whitespace-nowrap">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                            </svg>
                            <span>Apply</span>
                        </button>
                        <a href="{{ route('user.dashboard') }}" class="bg-gradient-to-r from-gray-200 to-gray-300 hover:from-gray-300 hover:to-gray-400 text-gray-800 px-6 py-2.5 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 flex items-center space-x-2 whitespace-nowrap">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            <span>Clear</span>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Results Count -->
        <div class="mb-8">
            <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-xl px-6 py-3 shadow-lg border-2 border-red-500">
                <div class="flex items-center space-x-3">
                    <div class="bg-white/20 rounded-lg p-2">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <p class="text-white font-bold">
                        Showing <span class="text-xl">{{ $products->count() }}</span> 
                        <span class="text-red-100">product{{ $products->count() !== 1 ? 's' : '' }}</span>
                    </p>
                </div>
            </div>
        </div>
        
        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach($products as $product)
                    <div class="bg-white rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden border-2 border-gray-200 group transform hover:-translate-y-3 hover:border-red-300">
                        <!-- Product Image -->
                        <div class="relative overflow-hidden bg-gradient-to-br from-gray-50 via-gray-100 to-gray-50 h-64">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                alt="{{ $product->name }}" 
                                class="w-full h-full object-cover group-hover:scale-125 transition-transform duration-700">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 via-gray-200 to-gray-100">
                                    <svg class="w-24 h-24 text-gray-400 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                            <!-- Category Badge -->
                            <div class="absolute top-4 left-4">
                                <span class="px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white text-xs font-bold rounded-full shadow-lg backdrop-blur-sm">
                                    {{ $product->category }}
                                </span>
                            </div>
                            <!-- Stock Badge -->
                            @if($product->quantity > 0)
                                <div class="absolute top-4 right-4">
                                    <span class="px-3 py-1.5 bg-green-500 text-white text-xs font-bold rounded-full shadow-lg">
                                        In Stock
                                    </span>
                                </div>
                            @else
                                <div class="absolute top-4 right-4">
                                    <span class="px-3 py-1.5 bg-red-500 text-white text-xs font-bold rounded-full shadow-lg">
                                        Out of Stock
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Product Info -->
                        <div class="p-6">
                            <!-- Product Name -->
                            <h3 class="text-2xl font-extrabold text-gray-900 mb-3 line-clamp-1 group-hover:text-red-700 transition-colors duration-300">{{ $product->name }}</h3>

                            <!-- Description -->
                            <p class="text-gray-600 text-sm mb-5 line-clamp-2 min-h-[2.5rem] leading-relaxed">
                                {{ $product->description }}
                            </p>

                            <!-- Price and Quantity -->
                            <div class="flex items-center justify-between mb-5 pb-5 border-b-2 border-gray-200">
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-1">Price</p>
                                    <p class="text-3xl font-extrabold bg-gradient-to-r from-red-600 to-red-700 bg-clip-text text-transparent">₱{{ number_format($product->price, 2) }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-1">Stock</p>
                                    <div class="flex items-center space-x-1">
                                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                        <p class="text-xl font-bold text-gray-800">{{ $product->quantity }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            @if(!Auth::user()->isAdmin())
                                <div class="flex gap-3">
                                    <form action="{{ route('user.cart.store', $product) }}" method="POST" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" 
                                                {{ $product->quantity <= 0 ? 'disabled' : '' }}
                                                class="w-full bg-gradient-to-r from-red-600 via-red-700 to-red-800 hover:from-red-700 hover:via-red-800 hover:to-red-900 text-white py-3.5 rounded-xl font-bold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center justify-center space-x-2 border-2 border-red-500 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                            </svg>
                                            <span>{{ $product->quantity <= 0 ? 'Out of Stock' : 'Add to Cart' }}</span>
                                        </button>
                                    </form>
                                    <form action="{{ route('user.wishlist.store', $product) }}" method="POST" class="flex-shrink-0">
                                        @csrf
                                        <button type="submit" 
                                                class="w-14 h-14 bg-gradient-to-r {{ in_array($product->id, $wishlistProductIds ?? []) ? 'from-red-600 to-red-700' : 'from-red-500 to-red-600 hover:from-red-600 hover:to-red-700' }} text-white rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 border-2 border-red-400 flex items-center justify-center">
                                            <svg class="w-6 h-6 {{ in_array($product->id, $wishlistProductIds ?? []) ? 'fill-current' : '' }}" fill="{{ in_array($product->id, $wishlistProductIds ?? []) ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="text-center py-2">
                                    <p class="text-sm text-gray-500 italic">Admin view only - Cart and Wishlist features are for regular users</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-gradient-to-br from-white via-gray-50 to-white rounded-3xl shadow-2xl border-2 border-gray-200 p-16 text-center">
                <div class="max-w-md mx-auto">
                    <div class="bg-gradient-to-br from-gray-100 to-gray-200 rounded-full w-32 h-32 flex items-center justify-center mx-auto mb-6 shadow-lg">
                        <svg class="w-16 h-16 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <h3 class="text-3xl font-extrabold text-gray-900 mb-3">No Products Available</h3>
                    <p class="text-gray-700 text-lg mb-8 leading-relaxed">
                        We're currently updating our inventory. Check back soon for premium automotive parts!
                    </p>
                </div>
            </div>
        @endif
    </section>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-800 via-gray-900 to-black text-white py-12 mt-16">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h3 class="text-2xl font-bold mb-4">AutoHubs 🚗</h3>
            <p class="text-gray-300 mb-6">Premium • Quality • Performance</p>
            <p class="text-sm text-gray-400">© {{ date('Y') }} AutoHubs. All rights reserved.</p>
        </div>
    </footer>
</div>

<script>
    // User dropdown toggle
    const userMenuButton = document.getElementById('user-menu-button');
    const userDropdown = document.getElementById('user-dropdown');
    const dropdownArrow = document.getElementById('dropdown-arrow');

    if (userMenuButton) {
        userMenuButton.addEventListener('click', function(e) {
            e.stopPropagation();
            const isHidden = userDropdown.classList.contains('hidden');
            userDropdown.classList.toggle('hidden');
            if (dropdownArrow) {
                dropdownArrow.style.transform = isHidden ? 'rotate(180deg)' : 'rotate(0deg)';
            }
        });
    }

    document.addEventListener('click', function(e) {
        if (userMenuButton && !userMenuButton.contains(e.target) && userDropdown && !userDropdown.contains(e.target)) {
            userDropdown.classList.add('hidden');
            if (dropdownArrow) {
                dropdownArrow.style.transform = 'rotate(0deg)';
            }
        }
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Success/Error messages
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            timer: 2500,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
        @if(session('scroll_to_top'))
            window.scrollTo({ top: 0, behavior: 'smooth' });
        @endif
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session('error') }}',
            showConfirmButton: true
        });
    @endif

    @if(session('info'))
        Swal.fire({
            icon: 'info',
            title: 'Info',
            text: '{{ session('info') }}',
            timer: 2500,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    @endif
</script>
</body>
</html>
