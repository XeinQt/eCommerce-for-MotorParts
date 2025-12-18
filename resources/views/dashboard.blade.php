<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6 bg-gradient-to-br from-gray-50 via-white to-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Greeting Section -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    Good {{ now()->format('H') < 12 ? 'Morning' : (now()->format('H') < 18 ? 'Afternoon' : 'Evening') }}, {{ Auth::user()->name }}! 👋
                </h1>
                <p class="text-gray-600 text-lg">Your performance summary this week</p>
            </div>

            <!-- KPI Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Orders -->
                <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-200 p-6 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-4 rounded-xl">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold text-red-600 bg-red-100 px-3 py-1 rounded-full">
                            +{{ $todayOrders }} today
                        </span>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wider mb-2">Total Orders</h3>
                    <p class="text-4xl font-bold text-gray-900 mb-1">{{ $totalOrders }}</p>
                    <p class="text-xs text-gray-500">All time orders</p>
                </div>

                <!-- Total Customers -->
                <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-200 p-6 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 p-4 rounded-xl">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wider mb-2">Total Customers</h3>
                    <p class="text-4xl font-bold text-gray-900 mb-1">{{ $totalCustomers }}</p>
                    <p class="text-xs text-gray-500">Registered users</p>
                </div>

                <!-- Total Products -->
                <div class="bg-white rounded-2xl shadow-lg border-2 border-green-100 p-6 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-gradient-to-br from-purple-500 to-purple-600 p-4 rounded-xl">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold text-green-600 bg-green-100 px-3 py-1 rounded-full">
                            {{ $activeProducts }} active
                        </span>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wider mb-2">Total Products</h3>
                    <p class="text-4xl font-bold text-gray-900 mb-1">{{ $totalProducts }}</p>
                    <p class="text-xs text-gray-500">In inventory</p>
                </div>

                <!-- Total Revenue -->
                <div class="bg-white rounded-2xl shadow-lg border-2 border-green-100 p-6 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-gradient-to-br from-green-500 to-green-600 p-4 rounded-xl">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold text-green-600 bg-green-100 px-3 py-1 rounded-full">
                            ₱{{ number_format($todayRevenue, 2) }} today
                        </span>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wider mb-2">Total Revenue</h3>
                    <p class="text-4xl font-bold text-green-600 mb-1">₱{{ number_format($totalRevenue, 2) }}</p>
                    <p class="text-xs text-gray-500">Completed orders</p>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Performance Line Chart -->
                <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg border-2 border-green-100 p-6">
                    <div class="mb-4">
                        <h2 class="text-xl font-bold text-gray-900 mb-1">Performance Line Chart</h2>
                        <p class="text-sm text-gray-600">Order trends comparison this week vs last week</p>
                    </div>
                    <div class="flex justify-end mb-4 space-x-4">
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 rounded-full bg-blue-600"></div>
                            <span class="text-sm text-gray-600">This week</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 rounded-full bg-blue-300"></div>
                            <span class="text-sm text-gray-600">Last week</span>
                        </div>
                    </div>
                    <canvas id="performanceChart" height="100"></canvas>
                </div>

                <!-- Right Side Cards -->
                <div class="space-y-6">
                    <!-- Status Summary Card -->
                    <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-2xl shadow-lg p-6 text-white">
                        <h3 class="text-lg font-bold mb-4">Status Summary</h3>
                        <div class="mb-4">
                            <p class="text-sm text-blue-100 mb-1">Completed Orders</p>
                            <p class="text-4xl font-bold">{{ $completedOrders }}</p>
                        </div>
                        <div class="mt-4 pt-4 border-t border-blue-500">
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-blue-100">Processing</span>
                                <span class="font-semibold">{{ $processingOrders }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-blue-100">Cancelled</span>
                                <span class="font-semibold">{{ $cancelledOrders }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Analytics Cards -->
                    <div class="bg-white rounded-2xl shadow-lg border-2 border-green-100 p-6">
                        <div class="grid grid-cols-2 gap-4">
                            <!-- Total Visitors Donut -->
                            <div class="text-center">
                                <canvas id="visitorsChart" width="120" height="120"></canvas>
                                <p class="text-xs font-semibold text-gray-600 mt-2">Total Visitors</p>
                                <p class="text-lg font-bold text-gray-900">{{ $visitorPercentage }}%</p>
                            </div>
                            <!-- Visits Donut -->
                            <div class="text-center">
                                <canvas id="visitsChart" width="120" height="120"></canvas>
                                <p class="text-xs font-semibold text-gray-600 mt-2">Visits</p>
                                <p class="text-lg font-bold text-gray-900">{{ $totalVisits }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders Section -->
            <div class="bg-white rounded-2xl shadow-lg border-2 border-green-100 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Recent Orders</h2>
                    <a href="{{ route('admin.orders') }}" class="text-green-600 hover:text-green-700 font-semibold flex items-center space-x-2">
                        <span>View All</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                @if($recentOrders->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b-2 border-green-100">
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700 uppercase tracking-wider">Order #</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700 uppercase tracking-wider">Customer</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700 uppercase tracking-wider">Date</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                                    <th class="text-right py-3 px-4 text-sm font-semibold text-gray-700 uppercase tracking-wider">Total</th>
                                    <th class="text-center py-3 px-4 text-sm font-semibold text-gray-700 uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                    <tr class="border-b border-green-50 hover:bg-green-50 transition">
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
                                            <span class="px-3 py-1 rounded-full text-xs font-bold
                                                {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $order->status === 'processing' ? 'bg-blue-100 text-blue-800' : '' }}
                                                {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-4 text-right">
                                            <span class="font-bold text-green-600">₱{{ number_format($order->total_amount, 2) }}</span>
                                        </td>
                                        <td class="py-4 px-4 text-center">
                                            <a href="{{ route('admin.orders.show', $order) }}" 
                                               class="inline-flex items-center space-x-1 text-green-600 hover:text-green-700 font-semibold transition">
                                                <span>View</span>
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                </svg>
                                            </a>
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
                        <p class="text-gray-600">No orders yet</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <script>
        // Performance Line Chart
        const ctx = document.getElementById('performanceChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($days),
                    datasets: [{
                        label: 'This week',
                        data: @json($thisWeekOrders),
                        borderColor: 'rgb(37, 99, 235)',
                        backgroundColor: 'rgba(37, 99, 235, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        pointBackgroundColor: 'rgb(37, 99, 235)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2
                    }, {
                        label: 'Last week',
                        data: @json($lastWeekOrders),
                        borderColor: 'rgb(147, 197, 253)',
                        backgroundColor: 'rgba(147, 197, 253, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        pointBackgroundColor: 'rgb(147, 197, 253)',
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
                            titleFont: {
                                size: 14,
                                weight: 'bold'
                            },
                            bodyFont: {
                                size: 13
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                font: {
                                    size: 11
                                }
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            ticks: {
                                font: {
                                    size: 11
                                }
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }

        // Total Visitors Donut Chart
        const visitorsCtx = document.getElementById('visitorsChart');
        if (visitorsCtx) {
            const visitorPercentage = {{ $visitorPercentage }};
            new Chart(visitorsCtx, {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [visitorPercentage, 100 - visitorPercentage],
                        backgroundColor: [
                            'rgb(37, 99, 235)',
                            'rgb(229, 231, 235)'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            enabled: false
                        }
                    }
                }
            });
        }

        // Visits Donut Chart
        const visitsCtx = document.getElementById('visitsChart');
        if (visitsCtx) {
            const totalVisits = {{ $totalVisits }};
            const maxVisits = Math.max(totalVisits, 100);
            const visitPercentage = totalVisits > 0 ? Math.min((totalVisits / maxVisits) * 100, 100) : 0;
            
            new Chart(visitsCtx, {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [visitPercentage, 100 - visitPercentage],
                        backgroundColor: [
                            'rgb(147, 197, 253)',
                            'rgb(229, 231, 235)'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            enabled: false
                        }
                    }
                }
            });
        }
    </script>
</x-app-layout>
