<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Product') }}
        </h2>
    </x-slot>

    <div class="py-8 px-6 bg-gradient-to-br from-gray-50 via-white to-gray-50 min-h-screen">
        <!-- Header Section with Banner -->
        <div class="relative mb-8 rounded-2xl overflow-hidden bg-gradient-to-r from-gray-800 via-gray-900 to-black shadow-2xl">
            <div class="absolute inset-0 bg-black opacity-10"></div>
            <div class="relative px-8 py-10">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <h1 class="text-4xl font-extrabold text-white mb-2 flex items-center space-x-3">
                            <span class="text-5xl">🚗</span>
                            <span>Product Management</span>
                        </h1>
                        <p class="text-gray-300 text-lg">Manage your automotive parts inventory with ease</p>
                    </div>
                    <button id="openModalBtn" class="bg-white hover:bg-gray-50 text-red-700 py-4 px-8 rounded-xl shadow-xl hover:shadow-2xl transition-all duration-300 flex items-center space-x-3 transform hover:scale-105 font-bold text-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Add New Product</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Filter and Search Section -->
        <div class="bg-white rounded-2xl shadow-xl border-2 border-gray-200 p-8 mb-8 backdrop-blur-sm">
            <div class="flex items-center space-x-2 mb-6">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                </svg>
                <h2 class="text-2xl font-bold text-gray-800">Filter & Search</h2>
            </div>
            <form method="GET" action="{{ route('products.product') }}" id="filterForm" class="space-y-6">
                <!-- Search Bar -->
                <div>
                    <label class="block text-red-700 font-bold mb-3 text-sm uppercase tracking-wider">Search Products</label>
                    <div class="relative">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Search by name or description..."
                               class="w-full pl-14 pr-6 py-4 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-red-200 focus:border-red-500 transition-all bg-gradient-to-r from-gray-50 to-white text-gray-800 font-medium shadow-inner">
                        <svg class="absolute left-5 top-4 w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <!-- Status Filter -->
                    <div>
                        <label class="block text-red-700 font-bold mb-3 text-sm uppercase tracking-wider">Status</label>
                        <div class="relative">
                            <select name="status" class="w-full appearance-none border-2 border-gray-300 rounded-xl px-5 py-4 focus:ring-4 focus:ring-red-200 focus:border-red-500 transition-all bg-gradient-to-r from-gray-50 to-white text-gray-800 font-semibold shadow-inner cursor-pointer hover:border-red-400">
                                <option value="all" {{ request('status') == 'all' || !request('status') ? 'selected' : '' }}>All Status</option>
                                <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>✓ Active</option>
                                <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>✗ Inactive</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <label class="block text-red-700 font-bold mb-3 text-sm uppercase tracking-wider">Category</label>
                        <div class="relative">
                            <select name="category" class="w-full appearance-none border-2 border-gray-300 rounded-xl px-5 py-4 focus:ring-4 focus:ring-red-200 focus:border-red-500 transition-all bg-gradient-to-r from-gray-50 to-white text-gray-800 font-semibold shadow-inner cursor-pointer hover:border-red-400">
                                <option value="all" {{ request('category') == 'all' || !request('category') ? 'selected' : '' }}>All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>{{ $category }}</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Stock Filter -->
                    <div>
                        <label class="block text-red-700 font-bold mb-3 text-sm uppercase tracking-wider">Stock Status</label>
                        <div class="relative">
                            <select name="stock" class="w-full appearance-none border-2 border-gray-300 rounded-xl px-5 py-4 focus:ring-4 focus:ring-red-200 focus:border-red-500 transition-all bg-gradient-to-r from-gray-50 to-white text-gray-800 font-semibold shadow-inner cursor-pointer hover:border-red-400">
                                <option value="all" {{ request('stock') == 'all' || !request('stock') ? 'selected' : '' }}>All Stock</option>
                                <option value="in_stock" {{ request('stock') == 'in_stock' ? 'selected' : '' }}>✓ In Stock</option>
                                <option value="out_of_stock" {{ request('stock') == 'out_of_stock' ? 'selected' : '' }}>✗ Out of Stock</option>
                                <option value="low_stock" {{ request('stock') == 'low_stock' ? 'selected' : '' }}>⚠ Low Stock (≤10)</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Price Range Filter -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">
                    <div>
                        <label class="block text-red-700 font-bold mb-3 text-sm uppercase tracking-wider">Min Price (₱)</label>
                        <input type="number" 
                               name="price_min" 
                               value="{{ request('price_min') }}"
                               step="0.01"
                               min="0"
                               placeholder="0.00"
                               class="w-full border-2 border-gray-300 rounded-xl px-5 py-4 focus:ring-4 focus:ring-red-200 focus:border-red-500 transition-all bg-gradient-to-r from-gray-50 to-white text-gray-800 font-semibold shadow-inner">
                    </div>
                    <div>
                        <label class="block text-red-700 font-bold mb-3 text-sm uppercase tracking-wider">Max Price (₱)</label>
                        <input type="number" 
                               name="price_max" 
                               value="{{ request('price_max') }}"
                               step="0.01"
                               min="0"
                               placeholder="9999.99"
                               class="w-full border-2 border-gray-300 rounded-xl px-5 py-4 focus:ring-4 focus:ring-red-200 focus:border-red-500 transition-all bg-gradient-to-r from-gray-50 to-white text-gray-800 font-semibold shadow-inner">
                    </div>
                </div>

                <!-- Sort Options -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">
                    <!-- Sort by Name -->
                    <div>
                        <label class="block text-red-700 font-bold mb-3 text-sm uppercase tracking-wider">Sort by Name</label>
                        <div class="relative">
                            <select name="sort_name" class="w-full appearance-none border-2 border-gray-300 rounded-xl px-5 py-4 focus:ring-4 focus:ring-red-200 focus:border-red-500 transition-all bg-gradient-to-r from-gray-50 to-white text-gray-800 font-semibold shadow-inner cursor-pointer hover:border-red-400">
                                <option value="">None</option>
                                <option value="a-z" {{ request('sort_name') == 'a-z' ? 'selected' : '' }}>A → Z</option>
                                <option value="z-a" {{ request('sort_name') == 'z-a' ? 'selected' : '' }}>Z → A</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Sort by Price -->
                    <div>
                        <label class="block text-red-700 font-bold mb-3 text-sm uppercase tracking-wider">Sort by Price</label>
                        <div class="relative">
                            <select name="sort_price" class="w-full appearance-none border-2 border-gray-300 rounded-xl px-5 py-4 focus:ring-4 focus:ring-red-200 focus:border-red-500 transition-all bg-gradient-to-r from-gray-50 to-white text-gray-800 font-semibold shadow-inner cursor-pointer hover:border-red-400">
                                <option value="">None</option>
                                <option value="low-high" {{ request('sort_price') == 'low-high' ? 'selected' : '' }}>Low → High</option>
                                <option value="high-low" {{ request('sort_price') == 'high-low' ? 'selected' : '' }}>High → Low</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter Buttons -->
                <div class="flex gap-4 mt-8 pt-6 border-t-2 border-gray-200">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-red-600 via-red-700 to-red-800 hover:from-red-700 hover:via-red-800 hover:to-green-900 text-white px-8 py-4 rounded-xl font-bold text-lg shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        <span>Apply Filters</span>
                    </button>
                    <a href="{{ route('products.product') }}" class="flex-1 bg-gradient-to-r from-gray-200 to-gray-300 hover:from-gray-300 hover:to-gray-400 text-gray-800 px-8 py-4 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <span>Clear Filters</span>
                    </a>
                </div>
            </form>
        </div>

        <!-- Results Count -->
        <div class="mb-6">
            <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-xl px-6 py-4 shadow-lg border-2 border-red-500">
                <div class="flex items-center space-x-3">
                    <div class="bg-white/20 rounded-lg p-2">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <p class="text-white font-bold text-lg">
                        Showing <span class="text-2xl">{{ $products->count() }}</span> 
                        <span class="text-gray-100">product{{ $products->count() !== 1 ? 's' : '' }}</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach ($products as $product)
                    <div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-200/50 hover:border-red-400 transform hover:-translate-y-2">
                        <!-- Product Image Section -->
                        <div class="relative h-64 bg-gradient-to-br from-gray-50 to-gray-100 overflow-hidden">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                alt="{{ $product->name }}" 
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <div class="text-center">
                                        <svg class="w-20 h-20 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <p class="text-xs text-gray-400 font-medium">No Image</p>
                                    </div>
                                </div>
                            @endif
                            
                            <!-- Status Badge -->
                            <div class="absolute top-3 right-3 z-10">
                                <span class="px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest {{ $product->status === 'Active' ? 'bg-gray-500 text-white' : 'bg-red-500 text-white' }} shadow-xl backdrop-blur-md">
                                    {{ $product->status }}
                                </span>
                            </div>

                            <!-- Quick View Overlay -->
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-500 flex items-center justify-center">
                                <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-500 transform translate-y-4 group-hover:translate-y-0">
                                    <div class="bg-white/95 backdrop-blur-sm rounded-full p-3 shadow-xl">
                                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Product Info Section -->
                        <div class="p-5 bg-white">
                            <!-- Category Tag -->
                            <div class="mb-3">
                                <span class="inline-flex items-center px-3 py-1 rounded-md bg-gray-50 border border-gray-200 text-red-700 text-[11px] font-bold uppercase tracking-wider">
                                    <svg class="w-3 h-3 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"></path>
                                    </svg>
                                    {{ $product->category }}
                                </span>
                            </div>

                            <!-- Product Name -->
                            <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-1 group-hover:text-red-700 transition-colors">
                                {{ $product->name }}
                            </h3>

                            <!-- Description -->
                            <p class="text-sm text-gray-500 mb-4 line-clamp-2 min-h-[2.5rem] leading-snug">
                                {{ $product->description }}
                            </p>

                            <!-- Price and Stock Row -->
                            <div class="flex items-end justify-between mb-4 pb-4 border-b border-gray-100">
                                <div>
                                    <p class="text-[10px] text-gray-400 uppercase tracking-widest font-semibold mb-1">Price</p>
                                    <p class="text-2xl font-black text-red-600 leading-none">₱{{ number_format($product->price, 2) }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[10px] text-gray-400 uppercase tracking-widest font-semibold mb-1">Stock</p>
                                    <div class="flex items-center justify-end space-x-1.5">
                                        <svg class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                                        </svg>
                                        <span class="text-base font-bold text-gray-800">{{ $product->quantity }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex gap-2.5">
                                <button 
                                    onclick="openEditModal('{{ $product->id }}', '{{ addslashes($product->name) }}', '{{ $product->price }}', '{{ addslashes($product->description) }}', '{{ addslashes($product->category) }}', '{{ $product->quantity }}', '{{ $product->image }}')"
                                    class="flex-1 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white py-2.5 px-4 rounded-lg font-bold text-sm transition-all duration-300 shadow-md hover:shadow-lg transform hover:scale-[1.02] flex items-center justify-center space-x-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    <span>Edit</span>
                                </button>

                                @if ($product->status === 'Active')
                                    <form action="{{ route('products.deactivate', $product->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="deactivateBtn w-full bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white py-2.5 px-4 rounded-lg font-bold text-sm transition-all duration-300 shadow-md hover:shadow-lg transform hover:scale-[1.02]">
                                            Deactivate
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('products.activate', $product->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="w-full bg-gradient-to-r from-gray-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white py-2.5 px-4 rounded-lg font-bold text-sm transition-all duration-300 shadow-md hover:shadow-lg transform hover:scale-[1.02]">
                                            Activate
                                        </button>
                                    </form>
                                @endif
                            </div>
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
                    <h3 class="text-3xl font-extrabold text-gray-900 mb-3">No Products Found</h3>
                    <p class="text-gray-600 mb-8 text-lg">Try adjusting your filters or add a new product to get started.</p>
                    <button id="openModalBtnEmpty" onclick="document.getElementById('openModalBtn').click()" class="bg-gradient-to-r from-red-600 via-red-700 to-red-800 hover:from-red-700 hover:via-red-800 hover:to-green-900 text-white py-4 px-10 rounded-xl font-bold text-lg shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-110 flex items-center space-x-2 mx-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Add Your First Product</span>
                    </button>
                </div>
            </div>
        @endif

        </div>

        <div id="productModal" class="hidden fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl w-full max-w-md p-8 shadow-2xl relative border-2 border-green-100 max-h-[90vh] overflow-y-auto">

            <!-- Close Button -->
            <button id="closeModalBtn" 
                class="absolute top-4 right-4 text-gray-400 hover:text-red-600 text-3xl font-bold transition transform hover:rotate-90 duration-200 w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-50">
                &times;
            </button>

            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full mb-4">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Add New Product</h2>
                <p class="text-gray-600 text-sm">Fill in the details below</p>
            </div>

            <!-- Product Form -->
            <form id="productForm" method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Product Image -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-1">Product Image</label>
                    <input 
                        required
                        type="file" 
                        accept="image/*" 
                        id="productImageInput"
                        name="image"
                        class="w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 cursor-pointer transition">

                    <div id="imagePreview" class="mt-3 hidden">
                        <img id="previewImg" src="#" alt="Image Preview" class="w-28 h-28 object-cover rounded-lg border border-gray-200 shadow-sm">
                    </div>
                </div>

                <!-- Product Name -->
                <div class="mb-3">
                    <label class="block text-gray-700 font-medium mb-1">Product Name</label>
                    <input required type="text" name="name"
                        class="w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="block text-gray-700 font-medium mb-1">Description</label>
                    <textarea required name="description" rows="2"
                        class="w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition resize-none"></textarea>
                </div>

                <!-- Price & Quantity -->
                <div class="flex gap-4">
                    <div class="w-1/2">
                        <label class="block text-gray-700 font-medium mb-1">Price (₱)</label>
                        <input required type="number" name="price"
                            class="w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                    </div>
                    <div class="w-1/2">
                        <label class="block text-gray-700 font-medium mb-1">Quantity</label>
                        <input required type="number" name="quantity"
                            class="w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                    </div>
                </div>

                <!-- Category -->
                <div class="mt-3">
                    <label class="block text-gray-700 font-medium mb-1">Category</label>
                    <input required type="text" name="category"
                        class="w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                </div>

                <!-- Buttons -->
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" id="cancelModalBtn"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>


    <!-- Edit Product Modal -->
    <div id="editProductModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-2xl w-full max-w-lg p-6 shadow-lg relative">
            
            <form id="editProductForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                 <!-- ✅ Image Upload Section -->
                <div class="mb-4">
                    <h2 class="text-xl font-semibold mb-4">Edit Product</h2>
                    <label class="block text-gray-700 font-medium mb-1">Image</label>
                    <input type="file" name="image" id="editProductImageInput" class="w-full border rounded-md px-3 py-2">
                    
                    <!-- Image Preview -->
                    <div id="editImagePreview" class="mt-3 hidden flex justify-center">
                        <img 
                            id="editPreviewImg" 
                            src="" 
                            alt="Preview" 
                            class="w-40 h-40 object-cover rounded-lg border border-gray-300 shadow-sm"
                        >
                    </div>
                </div>

                <div>
                    <div class="mb-3">
                        <label class="block text-gray-700 font-medium mb-1">Name</label>
                        <input type="text" name="name" id="editName" class="w-full border rounded-md px-3 py-2">
                    </div>

                     <div class="mb-3">
                        <label class="block text-gray-700 font-medium mb-1">Description</label>
                        <input type="text" name="description" id="editDescription" class="w-full border rounded-md px-3 py-2">
                    </div>

                     <div class="flex justify-between w-full gap-4">
                        <div class="mb-3 w-[50%]">
                            <label class="block text-gray-700 font-medium mb-1">Price (₱)</label>
                             <input type="number" name="price" id="editPrice" class="w-full border rounded-md px-3 py-2">
                        </div>

                        <div class="mb-3 w-[50%]">
                            <label class="block text-gray-700 font-medium mb-1">Quantity</label>
                            <input type="number" name="quantity" id="editQuantity" class="w-full border rounded-md px-3 py-2">
                        </div>

                    </div>
                    <div class="mb-3">
                        <label class="block text-gray-700 font-medium mb-1">Category</label>
                        <input type="text" name="category" id="editCategory" class="w-full border rounded-md px-3 py-2">
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button" onclick="closeEditModal()" class="bg-gray-300 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-400 transition">
                            Cancel
                        </button>
                        <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:yellow-blue-700 transition">
                            Update
                        </button>
                    </div>
                 </div>
            </form>
        </div>
    </div>


    <script>
document.addEventListener('DOMContentLoaded', function () {
    // Modal Elements
    const modal = document.getElementById('productModal');
    const openModalBtn = document.getElementById('openModalBtn');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const cancelModalBtn = document.getElementById('cancelModalBtn');

    // 🟢 OPEN MODAL
    openModalBtn.addEventListener('click', () => {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden'); // prevent background scroll
    });

    // 🔴 CLOSE MODAL (X button or cancel)
    [closeModalBtn, cancelModalBtn].forEach(btn => {
        btn.addEventListener('click', () => {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        });
    });

    // ⚫ CLOSE MODAL WHEN CLICKING OUTSIDE THE BOX
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    });

    // 🖼️ IMAGE PREVIEW
    const imageInput = document.getElementById('productImageInput');
    const previewContainer = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');

    imageInput.addEventListener('change', function (event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                previewImg.src = e.target.result;
                previewContainer.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>



    <!-- ✅ SweetAlert Script -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            timer: 2500,
            showConfirmButton: false
        }).then(() => {
            // Close modal after success
            const modal = document.getElementById('productModal');
            if (modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
                // Reset form
                document.getElementById('productForm').reset();
                document.getElementById('imagePreview').classList.add('hidden');
            }
        });
    @endif

    @if (session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Duplicate Product',
            text: '{{ session('error') }}',
            showConfirmButton: true
        });
    @endif
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const deactivateButtons = document.querySelectorAll('.deactivateBtn');

        deactivateButtons.forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();

                const form = button.closest('form'); // get the parent form

                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you really want to deactivate this product?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, deactivate',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit(); 
                    }
                });
            });
        });
    });
    </script>

    <script>
function openEditModal(id, name, price, description, category, quantity, image) {
    const modal = document.getElementById('editProductModal');
    const form = document.getElementById('editProductForm');

    // 🟢 Set form action dynamically
    form.action = `/products/${id}`; // adjust if your route prefix differs

    // 🧩 Fill in existing product data
    document.getElementById('editName').value = name;
    document.getElementById('editPrice').value = price;
    document.getElementById('editDescription').value = description;
    document.getElementById('editCategory').value = category;
    document.getElementById('editQuantity').value = quantity;

    // 🖼️ Set image preview
    const previewContainer = document.getElementById('editImagePreview');
    const previewImg = document.getElementById('editPreviewImg');

    if (image) {
        previewImg.src = `/storage/${image}`;
        previewContainer.classList.remove('hidden');
    } else {
        previewContainer.classList.add('hidden');
    }

    // 🟢 Show modal
    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

// 🔴 Close edit modal
function closeEditModal() {
    const modal = document.getElementById('editProductModal');
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

// 🖼️ Handle image preview update when editing
document.addEventListener('DOMContentLoaded', () => {
    const editImageInput = document.getElementById('editProductImageInput');
    const editPreviewContainer = document.getElementById('editImagePreview');
    const editPreviewImg = document.getElementById('editPreviewImg');

    editImageInput.addEventListener('change', function (event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                editPreviewImg.src = e.target.result;
                editPreviewContainer.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>


    <!-- 🔸 SCRIPT FOR MODAL -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</x-app-layout>
