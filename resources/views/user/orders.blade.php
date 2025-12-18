<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Orders - AutoHubs</title>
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
                    <a href="{{ route('user.cart') }}" class="px-4 py-2 text-gray-700 hover:text-red-700 font-semibold transition">Cart</a>
                    <a href="{{ route('user.wishlist') }}" class="px-4 py-2 text-gray-700 hover:text-red-700 font-semibold transition">Wishlist</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-8">My Orders</h1>

        @if($orders->count() > 0)
            <div class="space-y-6">
                @foreach($orders as $order)
                    <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-200 p-6 hover:shadow-xl transition-all duration-300">
                        <!-- Order Header -->
                        <div class="flex justify-between items-start mb-6 pb-6 border-b-2 border-gray-200">
                            <div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">Order #{{ $order->order_number }}</h3>
                                <p class="text-sm text-gray-600">Placed on {{ $order->created_at->format('F d, Y h:i A') }}</p>
                            </div>
                            <div class="text-right">
                                <span class="px-4 py-2 rounded-full text-sm font-bold
                                    {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $order->status === 'processing' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $order->status === 'completed' ? 'bg-gray-100 text-gray-800' : '' }}
                                    {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                                <p class="text-2xl font-extrabold text-red-600 mt-2">₱{{ number_format($order->total_amount, 2) }}</p>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="mb-6">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">Order Items</h4>
                            <div class="space-y-3">
                                @foreach($order->orderItems as $item)
                                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-200">
                                        <div class="flex items-center space-x-4">
                                            <div class="w-16 h-16 rounded-lg overflow-hidden bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                                                @if($item->product->image)
                                                    <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                                @else
                                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="font-semibold text-gray-900">{{ $item->product->name }}</p>
                                                <p class="text-sm text-gray-600">Quantity: {{ $item->quantity }} × ₱{{ number_format($item->price, 2) }}</p>
                                            </div>
                                        </div>
                                        <p class="font-bold text-red-600">₱{{ number_format($item->subtotal, 2) }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Shipping Information -->
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                            <h4 class="text-lg font-semibold text-gray-900 mb-3">Shipping Information</h4>
                            <div class="space-y-2 text-sm text-gray-700">
                                <p><span class="font-semibold">Address:</span> {{ $order->shipping_address }}</p>
                                <p><span class="font-semibold">Phone:</span> {{ $order->phone }}</p>
                                <p>
                                    <span class="font-semibold">Payment:</span>
                                    @if($order->payment_method === 'cod')
                                        Cash on Delivery
                                    @elseif($order->payment_method === 'ewallet')
                                        E‑Wallet
                                        @if($order->payment_provider || $order->payment_reference)
                                            <span class="text-gray-500">({{ trim(($order->payment_provider ?? '') . ' ' . ($order->payment_reference ?? '')) }})</span>
                                        @endif
                                    @elseif($order->payment_method === 'card')
                                        Credit/Debit Card
                                        @if($order->card_last4)
                                            <span class="text-gray-500">(**** {{ $order->card_last4 }})</span>
                                        @endif
                                    @else
                                        <span class="text-gray-500">Not specified</span>
                                    @endif
                                </p>
                                @if($order->notes)
                                    <p><span class="font-semibold">Notes:</span> {{ $order->notes }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-200 p-16 text-center">
                <div class="max-w-md mx-auto">
                    <div class="bg-gradient-to-br from-gray-100 to-gray-200 rounded-full w-32 h-32 flex items-center justify-center mx-auto mb-6 shadow-lg">
                        <svg class="w-16 h-16 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <h3 class="text-3xl font-extrabold text-gray-900 mb-3">No Orders Yet</h3>
                    <p class="text-gray-700 text-lg mb-8">You haven't placed any orders yet. Start shopping to see your orders here!</p>
                    <a href="{{ route('user.dashboard') }}" class="inline-block bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white py-4 px-8 rounded-xl font-bold text-lg shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                        Start Shopping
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
</script>
</body>
</html>

