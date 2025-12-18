<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cart - AutoHubs</title>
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
                    <a href="{{ route('user.dashboard') }}" class="px-4 py-2 text-gray-700 hover:text-red-700 font-semibold transition">Back to Shop</a>
                    <a href="{{ route('user.wishlist') }}" class="px-4 py-2 text-gray-700 hover:text-red-700 font-semibold transition">Wishlist</a>
                    <a href="{{ route('user.orders') }}" class="px-4 py-2 text-gray-700 hover:text-red-700 font-semibold transition">Orders</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-8">Shopping Cart</h1>

        @if($carts->count() > 0)
            <div class="flex flex-col gap-8">
                <!-- Cart Items -->
                <div class="space-y-4">
                    @foreach($carts as $cart)
                        <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-200 p-6 hover:shadow-xl transition-all duration-300">
                            <div class="flex gap-6">
                                <!-- Product Image -->
                                <div class="flex-shrink-0 w-32 h-32 rounded-xl overflow-hidden bg-gradient-to-br from-gray-50 to-gray-100">
                                    @if($cart->product->image)
                                        <img src="{{ asset('storage/' . $cart->product->image) }}" alt="{{ $cart->product->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <!-- Product Info -->
                                <div class="flex-1">
                                    <div class="flex justify-between items-start mb-3">
                                        <div>
                                            <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $cart->product->name }}</h3>
                                            <p class="text-sm text-gray-600 mb-2">{{ $cart->product->category }}</p>
                                            <p class="text-2xl font-extrabold text-red-600">₱{{ number_format($cart->product->price, 2) }}</p>
                                        </div>
                                        <form action="{{ route('user.cart.destroy', $cart) }}" method="POST" class="flex-shrink-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 transition p-2 hover:bg-red-50 rounded-lg">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Quantity Control -->
                                    <div class="flex items-center space-x-4">
                                        <form action="{{ route('user.cart.update', $cart) }}" method="POST" class="flex items-center space-x-2">
                                            @csrf
                                            @method('PATCH')
                                            <label class="text-sm font-semibold text-gray-700">Quantity:</label>
                                            <input type="number" name="quantity" value="{{ $cart->quantity }}" min="1" max="{{ $cart->product->quantity }}" 
                                                class="w-20 px-3 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 text-center font-semibold">
                                            <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition shadow-md hover:shadow-lg">
                                                Update
                                            </button>
                                        </form>
                                    </div>

                                    <div class="mt-3 pt-3 border-t border-gray-200">
                                        <p class="text-sm text-gray-600">
                                            Subtotal: <span class="font-bold text-red-700 text-lg">₱{{ number_format($cart->product->price * $cart->quantity, 2) }}</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Order Summary -->
                <div>
                    <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-200 p-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Order Summary</h2>

                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between text-gray-700">
                                <span>Subtotal ({{ $carts->sum('quantity') }} items)</span>
                                <span class="font-semibold">₱{{ number_format($total, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-700">
                                <span>Delivery Fee</span>
                                <span class="font-semibold">₱50.00</span>
                            </div>
                            <div class="border-t-2 border-gray-200 pt-4">
                                <div class="flex justify-between text-xl font-bold text-red-700">
                                    <span>Total</span>
                                    <span>₱{{ number_format($total + 50, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Order Form -->
                        <form action="{{ route('user.orders.store') }}" method="POST" id="orderForm">
                            @csrf
                            
                            @if($errors->any())
                                <div class="mb-4 p-4 bg-red-50 border-2 border-red-200 rounded-xl">
                                    <h4 class="font-bold text-red-700 mb-2">Please fix the following errors:</h4>
                                    <ul class="list-disc list-inside text-sm text-red-600">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Shipping Information</h3>
                            
                            <div class="space-y-4 mb-6">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Street Address *</label>
                                    <input type="text" name="street_address" value="{{ old('street_address') }}" required
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                                        placeholder="e.g., 123 Main Street">
                                    @error('street_address')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">City *</label>
                                        <input type="text" name="city" value="{{ old('city') }}" required
                                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                                            placeholder="City">
                                        @error('city')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Province *</label>
                                        <input type="text" name="province" value="{{ old('province') }}" required
                                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                                            placeholder="Province">
                                        @error('province')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Zip Code *</label>
                                        <input type="text" name="zip_code" value="{{ old('zip_code') }}" required
                                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                                            placeholder="1234">
                                        @error('zip_code')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number *</label>
                                        <input type="text" name="phone" value="{{ old('phone') }}" required
                                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                                            placeholder="09XX XXX XXXX">
                                        @error('phone')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Delivery Notes (Optional)</label>
                                    <textarea name="notes" rows="3" 
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition resize-none"
                                        placeholder="Any special instructions for delivery...">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <h3 class="text-lg font-bold text-gray-900 mb-4">Payment Method</h3>

                            <div class="space-y-4 mb-6">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="payment_method" value="cod" class="peer sr-only" {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}>
                                        <div class="p-4 rounded-xl border-2 border-gray-200 bg-white peer-checked:border-red-500 peer-checked:ring-2 peer-checked:ring-red-200 transition">
                                            <p class="font-bold text-gray-900">Cash on Delivery</p>
                                            <p class="text-sm text-gray-600 mt-1">Pay when you receive the items.</p>
                                        </div>
                                    </label>

                                    <label class="cursor-pointer">
                                        <input type="radio" name="payment_method" value="ewallet" class="peer sr-only" {{ old('payment_method') === 'ewallet' ? 'checked' : '' }}>
                                        <div class="p-4 rounded-xl border-2 border-gray-200 bg-white peer-checked:border-red-500 peer-checked:ring-2 peer-checked:ring-red-200 transition">
                                            <p class="font-bold text-gray-900">E‑Wallet</p>
                                            <p class="text-sm text-gray-600 mt-1">GCash / Maya / others.</p>
                                        </div>
                                    </label>

                                    <label class="cursor-pointer">
                                        <input type="radio" name="payment_method" value="card" class="peer sr-only" {{ old('payment_method') === 'card' ? 'checked' : '' }}>
                                        <div class="p-4 rounded-xl border-2 border-gray-200 bg-white peer-checked:border-red-500 peer-checked:ring-2 peer-checked:ring-red-200 transition">
                                            <p class="font-bold text-gray-900">Credit / Debit Card</p>
                                            <p class="text-sm text-gray-600 mt-1">Visa / Mastercard.</p>
                                        </div>
                                    </label>
                                </div>

                                @error('payment_method')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror

                                <!-- E-Wallet Fields -->
                                <div id="ewalletFields" class="hidden">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">E‑Wallet Provider *</label>
                                            <select name="payment_provider"
                                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                                <option value="">Select provider</option>
                                                <option value="GCash" {{ old('payment_provider') === 'GCash' ? 'selected' : '' }}>GCash</option>
                                                <option value="Maya" {{ old('payment_provider') === 'Maya' ? 'selected' : '' }}>Maya</option>
                                                <option value="Other" {{ old('payment_provider') === 'Other' ? 'selected' : '' }}>Other</option>
                                            </select>
                                            @error('payment_provider')
                                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Wallet Number / Reference *</label>
                                            <input type="text" name="payment_reference" value="{{ old('payment_reference') }}"
                                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                                                placeholder="e.g., 09XX XXX XXXX">
                                            @error('payment_reference')
                                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Fields -->
                                <div id="cardFields" class="hidden">
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div class="md:col-span-2">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Card Number *</label>
                                            <input type="text" name="card_number" value="{{ old('card_number') }}"
                                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                                                placeholder="1234 5678 9012 3456" inputmode="numeric" autocomplete="cc-number">
                                            @error('card_number')
                                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Expiry *</label>
                                            <input type="text" name="card_expiry" value="{{ old('card_expiry') }}"
                                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                                                placeholder="MM/YY" autocomplete="cc-exp">
                                            @error('card_expiry')
                                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">CVV *</label>
                                            <input type="password" name="card_cvv" value="{{ old('card_cvv') }}"
                                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                                                placeholder="***" inputmode="numeric" autocomplete="cc-csc" maxlength="4">
                                            @error('card_cvv')
                                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <p class="md:col-span-3 text-xs text-gray-500">
                                            For safety, we only store the last 4 digits of your card.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" 
                                class="w-full bg-gradient-to-r from-red-600 via-red-700 to-red-800 hover:from-red-700 hover:via-red-800 hover:to-red-900 text-white py-4 rounded-xl font-bold text-lg shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                                Place Order
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-200 p-16 text-center">
                <div class="max-w-md mx-auto">
                    <div class="bg-gradient-to-br from-gray-100 to-gray-200 rounded-full w-32 h-32 flex items-center justify-center mx-auto mb-6 shadow-lg">
                        <svg class="w-16 h-16 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-3xl font-extrabold text-gray-900 mb-3">Your Cart is Empty</h3>
                    <p class="text-gray-700 text-lg mb-8">Start adding products to your cart!</p>
                    <a href="{{ route('user.dashboard') }}" class="inline-block bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white py-4 px-8 rounded-xl font-bold text-lg shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                        Continue Shopping
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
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
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session('error') }}',
            showConfirmButton: true
        });
    @endif

    (function () {
        const ewalletFields = document.getElementById('ewalletFields');
        const cardFields = document.getElementById('cardFields');

        function updatePaymentFields() {
            const selected = document.querySelector('input[name="payment_method"]:checked');
            const method = selected ? selected.value : 'cod';

            if (ewalletFields) ewalletFields.classList.toggle('hidden', method !== 'ewallet');
            if (cardFields) cardFields.classList.toggle('hidden', method !== 'card');
        }

        document.querySelectorAll('input[name="payment_method"]').forEach((el) => {
            el.addEventListener('change', updatePaymentFields);
        });

        updatePaymentFields();
    })();
</script>
</body>
</html>

