<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
/>

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">

    <!-- Sidebar Layout -->
    <div class="flex h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-gray-50 flex flex-col fixed h-full shadow-lg">
            <div class="flex items-center justify-center h-16 border-b border-gray-700 bg-gradient-to-r from-gray-800 via-gray-900 to-gray-800">
                <a href="{{ url('/dashboard') }}" class="flex items-center space-x-2 group">
                    <span class="text-3xl group-hover:scale-110 transition-transform duration-200">🚗</span>
                    <h1 class="text-xl font-extrabold text-white group-hover:text-red-500 transition">
                        AutoHubs
                    </h1>
                </a>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2">
                <!-- Dashboard Link -->
                <a href="{{ url('/dashboard') }}"
                class="flex items-center space-x-2 px-3 py-2 rounded-md text-sm font-medium transition
                        {{ request()->is('dashboard') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fa-solid fa-house w-5 text-gray-400"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Product Link -->
                <a href="{{ url('/product') }}"
                class="flex items-center space-x-2 px-3 py-2 rounded-md text-sm font-medium transition
                        {{ request()->is('product') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fa-solid fa-box w-5 text-gray-400"></i>
                    <span>Product</span>
                </a>

                <!-- Orders Link -->
                <a href="{{ url('/admin/orders') }}"
                class="flex items-center space-x-2 px-3 py-2 rounded-md text-sm font-medium transition
                        {{ request()->is('admin/orders') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fa-solid fa-clipboard-list w-5 text-gray-400"></i>
                    <span>Orders</span>
                </a>

                <!-- Reports Link -->
                <a href="{{ route('admin.reports') }}"
                class="flex items-center space-x-2 px-3 py-2 rounded-md text-sm font-medium transition
                        {{ request()->is('admin/reports') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fa-solid fa-chart-line w-5 text-gray-400"></i>
                    <span>Reports</span>
                </a>

                <!-- Settings Link -->
                <a href="{{ route('admin.settings') }}"
                class="flex items-center space-x-2 px-3 py-2 rounded-md text-sm font-medium transition
                        {{ request()->is('admin/settings') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fa-solid fa-gear w-5 text-gray-400"></i>
                    <span>Settings</span>
                </a> 
            </nav>

            <!-- Footer -->
            <div class="border-t border-gray-700 p-4">
                @auth
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-300">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm text-red-400 hover:text-red-500 transition">Logout</button>
                        </form>
                    </div>
                @endauth
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 ml-64 p-6 overflow-y-auto bg-gray-50">
            <header class="mb-6 border-b pb-2 border-gray-300">
                <h2 class="text-2xl font-semibold text-gray-900">
                    {{ $header ?? 'Dashboard' }}
                </h2>
            </header>

            <main>
                {{ $slot }}
            </main>
        </div>
    </div>

</body>
</html>
