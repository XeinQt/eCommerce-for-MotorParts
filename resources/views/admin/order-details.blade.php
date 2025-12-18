<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order Details') }}
        </h2>
    </x-slot>

    <div class="py-8 px-6 bg-gradient-to-br from-gray-50 via-white to-gray-50 min-h-screen">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('admin.orders') }}" class="inline-flex items-center space-x-2 text-red-700 hover:text-red-800 font-semibold transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Back to Orders</span>
            </a>
        </div>

        <!-- Order Details Card -->
        <div class="bg-white rounded-2xl shadow-xl border-2 border-gray-200 p-8">
            <!-- Order Header -->
            <div class="flex justify-between items-start mb-8 pb-6 border-b-2 border-gray-200">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Order #{{ $order->order_number }}</h1>
                    <p class="text-sm text-gray-600 mb-1">
                        <span class="font-semibold">Customer:</span> {{ $order->user->name }} ({{ $order->user->email }})
                    </p>
                    <p class="text-sm text-gray-600">
                        <span class="font-semibold">Placed on:</span> {{ $order->created_at->format('F d, Y h:i A') }}
                    </p>
                </div>
                <div class="text-right">
                    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="mb-4">
                        @csrf
                        @method('PATCH')
                        <select name="status" onchange="this.form.submit()" 
                            class="px-5 py-3 rounded-xl font-bold text-sm border-2
                            {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800 border-yellow-300' : '' }}
                            {{ $order->status === 'processing' ? 'bg-blue-100 text-blue-800 border-blue-300' : '' }}
                            {{ $order->status === 'completed' ? 'bg-green-100 text-green-800 border-green-300' : '' }}
                            {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800 border-red-300' : '' }}">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </form>
                    <p class="text-4xl font-extrabold text-red-600">₱{{ number_format($order->total_amount, 2) }}</p>
                </div>
            </div>

            <!-- Order Items -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Order Items</h2>
                <div class="space-y-4">
                    @foreach($order->orderItems as $item)
                        <div class="flex items-center justify-between p-5 bg-gray-50 rounded-xl border-2 border-gray-200 hover:bg-gray-100 transition">
                            <div class="flex items-center space-x-5">
                                <div class="w-20 h-20 rounded-lg overflow-hidden bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center flex-shrink-0">
                                    @if($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-gray-900 mb-1">{{ $item->product->name }}</p>
                                    <p class="text-sm text-gray-600 mb-1">
                                        <span class="font-semibold">Category:</span> {{ $item->product->category }}
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        <span class="font-semibold">Quantity:</span> {{ $item->quantity }} × ₱{{ number_format($item->price, 2) }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-500 mb-1">Subtotal</p>
                                <p class="text-2xl font-extrabold text-red-600">₱{{ number_format($item->subtotal, 2) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary -->
            <div class="mb-8 p-6 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl border-2 border-gray-200">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Order Summary</h2>
                <div class="space-y-3">
                    <div class="flex justify-between text-gray-700">
                        <span class="font-semibold">Subtotal ({{ $order->orderItems->sum('quantity') }} items):</span>
                        <span class="font-bold">₱{{ number_format($order->orderItems->sum('subtotal'), 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span class="font-semibold">Delivery Fee:</span>
                        <span class="font-bold">₱50.00</span>
                    </div>
                    <div class="border-t-2 border-gray-300 pt-3 mt-3">
                        <div class="flex justify-between">
                            <span class="text-xl font-bold text-gray-900">Total:</span>
                            <span class="text-3xl font-extrabold text-red-600">₱{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Information -->
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl p-6 border-2 border-gray-200">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Shipping & Payment</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-700">
                    <div>
                        <p class="font-semibold mb-1 text-sm uppercase tracking-wider text-gray-600">Full Address</p>
                        <p class="text-gray-900 font-medium">{{ $order->shipping_address }}</p>
                    </div>
                    <div>
                        <p class="font-semibold mb-1 text-sm uppercase tracking-wider text-gray-600">Street Address</p>
                        <p class="text-gray-900 font-medium">{{ $order->street_address }}</p>
                    </div>
                    <div>
                        <p class="font-semibold mb-1 text-sm uppercase tracking-wider text-gray-600">City</p>
                        <p class="text-gray-900 font-medium">{{ $order->city }}</p>
                    </div>
                    <div>
                        <p class="font-semibold mb-1 text-sm uppercase tracking-wider text-gray-600">Province</p>
                        <p class="text-gray-900 font-medium">{{ $order->province }}</p>
                    </div>
                    <div>
                        <p class="font-semibold mb-1 text-sm uppercase tracking-wider text-gray-600">Zip Code</p>
                        <p class="text-gray-900 font-medium">{{ $order->zip_code }}</p>
                    </div>
                    <div>
                        <p class="font-semibold mb-1 text-sm uppercase tracking-wider text-gray-600">Phone Number</p>
                        <p class="text-gray-900 font-medium">{{ $order->phone }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="font-semibold mb-1 text-sm uppercase tracking-wider text-gray-600">Payment Method</p>
                        <p class="text-gray-900 font-medium">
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
                    </div>
                    @if($order->notes)
                        <div class="md:col-span-2">
                            <p class="font-semibold mb-1 text-sm uppercase tracking-wider text-gray-600">Delivery Notes</p>
                            <p class="text-gray-900 font-medium bg-white/50 p-3 rounded-lg">{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                timer: 2500,
                showConfirmButton: false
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
</x-app-layout>

