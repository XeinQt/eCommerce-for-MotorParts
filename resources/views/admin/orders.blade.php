<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Orders Management') }}
        </h2>
    </x-slot>

    <div class="py-8 px-6 bg-gradient-to-br from-gray-50 via-white to-gray-50 min-h-screen">
        <!-- Header Section -->
        <div class="relative mb-8 rounded-2xl overflow-hidden bg-gradient-to-r from-gray-800 via-gray-900 to-black shadow-2xl">
            <div class="absolute inset-0 bg-black opacity-10"></div>
            <div class="relative px-8 py-10">
                <h1 class="text-4xl font-extrabold text-white mb-2 flex items-center space-x-3">
                    <span class="text-5xl">📦</span>
                    <span>Orders Management</span>
                </h1>
                <p class="text-gray-300 text-lg">View and manage all customer orders</p>
            </div>
        </div>

        @if($orders->count() > 0)
            <div class="grid grid-cols-1 gap-6">
                @foreach($orders as $order)
                    <div class="bg-white rounded-2xl shadow-xl border-2 border-gray-200 p-6 hover:shadow-2xl transition-all duration-300">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h3 class="text-2xl font-bold text-gray-900 mb-2">Order #{{ $order->order_number }}</h3>
                                <p class="text-sm text-gray-600 mb-1">
                                    <span class="font-semibold">Customer:</span> {{ $order->user->name }} ({{ $order->user->email }})
                                </p>
                                <p class="text-sm text-gray-600 mb-3">
                                    <span class="font-semibold">Placed on:</span> {{ $order->created_at->format('F d, Y h:i A') }}
                                </p>
                                <div class="flex items-center space-x-4">
                                    <div>
                                        <span class="text-xs text-gray-500 uppercase tracking-wider">Items</span>
                                        <p class="text-lg font-bold text-gray-800">{{ $order->orderItems->sum('quantity') }}</p>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-500 uppercase tracking-wider">Total</span>
                                        <p class="text-2xl font-extrabold text-red-600">₱{{ number_format($order->total_amount, 2) }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col items-end space-y-3 ml-6">
                                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" 
                                        class="px-4 py-2 rounded-xl font-bold text-sm border-2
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
                                <a href="{{ route('admin.orders.show', $order) }}" 
                                   class="bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white px-6 py-2.5 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 flex items-center space-x-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    <span>View Details</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-xl border-2 border-gray-200 p-16 text-center">
                <div class="max-w-md mx-auto">
                    <div class="bg-gradient-to-br from-gray-100 to-gray-200 rounded-full w-32 h-32 flex items-center justify-center mx-auto mb-6 shadow-lg">
                        <svg class="w-16 h-16 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <h3 class="text-3xl font-extrabold text-gray-900 mb-3">No Orders Yet</h3>
                    <p class="text-gray-700 text-lg">No customer orders have been placed yet.</p>
                </div>
            </div>
        @endif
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
