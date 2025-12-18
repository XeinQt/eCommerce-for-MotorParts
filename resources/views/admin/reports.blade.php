<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reports') }}
        </h2>
    </x-slot>

    <div class="py-6 bg-gradient-to-br from-gray-50 via-white to-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Sales Reports & Analytics</h1>
                <p class="text-gray-600">Comprehensive insights into your business performance</p>
            </div>

            <!-- Date Range Filter -->
            <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-200 p-6 mb-6">
                <form method="GET" action="{{ route('admin.reports') }}" class="flex items-end space-x-4">
                    <div class="flex-1">
                        <label class="block text-gray-700 font-semibold mb-2">Start Date</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" 
                               class="w-full px-4 py-2 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-red-200 focus:border-red-500">
                    </div>
                    <div class="flex-1">
                        <label class="block text-gray-700 font-semibold mb-2">End Date</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" 
                               class="w-full px-4 py-2 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-red-200 focus:border-red-500">
                    </div>
                    <button type="submit" 
                            class="bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-300">
                        Filter
                    </button>
                </form>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-gradient-to-br from-red-600 to-red-700 p-4 rounded-xl">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wider mb-2">Total Sales</h3>
                    <p class="text-3xl font-bold text-red-600">₱{{ number_format($totalSales, 2) }}</p>
                    <p class="text-xs text-gray-500 mt-1">Completed orders only</p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg border-2 border-blue-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-4 rounded-xl">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wider mb-2">Total Orders</h3>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalOrders }}</p>
                    <p class="text-xs text-gray-500 mt-1">All statuses</p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg border-2 border-emerald-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 p-4 rounded-xl">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wider mb-2">Completed</h3>
                    <p class="text-3xl font-bold text-gray-900">{{ $completedOrders }}</p>
                    <p class="text-xs text-gray-500 mt-1">Successfully delivered</p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg border-2 border-yellow-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 p-4 rounded-xl">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wider mb-2">Pending</h3>
                    <p class="text-3xl font-bold text-gray-900">{{ $pendingOrders }}</p>
                    <p class="text-xs text-gray-500 mt-1">Awaiting processing</p>
                </div>
            </div>
           
            <!-- Purchase History -->
            <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-200 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Purchase History</h2>
                    <span class="text-sm text-gray-700 bg-gray-100 px-4 py-2 rounded-full font-semibold border border-gray-200">
                        {{ $purchaseHistory->count() }} {{ $purchaseHistory->count() === 1 ? 'Order' : 'Orders' }}
                    </span>
                </div>

                @if($purchaseHistory->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b-2 border-gray-200 bg-gray-50">
                                    <th class="text-left py-4 px-4 text-sm font-bold text-gray-700 uppercase tracking-wider">Order #</th>
                                    <th class="text-left py-4 px-4 text-sm font-bold text-gray-700 uppercase tracking-wider">Customer</th>
                                    <th class="text-left py-4 px-4 text-sm font-bold text-gray-700 uppercase tracking-wider">Date</th>
                                    <th class="text-left py-4 px-4 text-sm font-bold text-gray-700 uppercase tracking-wider">Items</th>
                                    <th class="text-left py-4 px-4 text-sm font-bold text-gray-700 uppercase tracking-wider">Status</th>
                                    <th class="text-right py-4 px-4 text-sm font-bold text-gray-700 uppercase tracking-wider">Total Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($purchaseHistory as $order)
                                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                        <td class="py-4 px-4">
                                            <span class="font-semibold text-gray-900">{{ $order->order_number }}</span>
                                        </td>
                                        <td class="py-4 px-4">
                                            <p class="text-gray-900 font-medium">{{ $order->user->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $order->user->email }}</p>
                                        </td>
                                        <td class="py-4 px-4">
                                            <p class="text-gray-600 text-sm">{{ $order->created_at->format('M d, Y') }}</p>
                                            <p class="text-xs text-gray-500">{{ $order->created_at->format('h:i A') }}</p>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="space-y-1">
                                                @foreach($order->orderItems->take(2) as $item)
                                                    <p class="text-sm text-gray-700">
                                                        <span class="font-semibold">{{ $item->quantity }}x</span> {{ $item->product->name }}
                                                    </p>
                                                @endforeach
                                                @if($order->orderItems->count() > 2)
                                                    <p class="text-xs text-gray-500">+{{ $order->orderItems->count() - 2 }} more</p>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-bold
                                                {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $order->status === 'processing' ? 'bg-blue-100 text-blue-800' : '' }}
                                                {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-4 text-right">
                                            <span class="font-bold text-red-600">₱{{ number_format($order->total_amount, 2) }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        <p class="text-gray-600 text-lg">No purchase history found for the selected date range</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <script>
        // Daily Sales Chart
        const dailySalesCtx = document.getElementById('dailySalesChart');
        if (dailySalesCtx) {
            const dailySalesData = @json($dailySales);
            const labels = dailySalesData.map(item => new Date(item.date).toLocaleDateString('en-US', { month: 'short', day: 'numeric' }));
            const sales = dailySalesData.map(item => parseFloat(item.total));

            new Chart(dailySalesCtx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Daily Sales (₱)',
                        data: sales,
                        borderColor: 'rgb(220, 38, 38)',
                        backgroundColor: 'rgba(220, 38, 38, 0.10)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        pointBackgroundColor: 'rgb(220, 38, 38)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 12,
                            callbacks: {
                                label: function(context) {
                                    return '₱' + parseFloat(context.parsed.y).toFixed(2);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '₱' + value.toFixed(0);
                                }
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }
    </script>
</x-app-layout>

