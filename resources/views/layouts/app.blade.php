<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'PrintFlow') }} | @yield('title')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
</head>
<body class="font-inter antialiased text-gray-800 flex flex-col min-h-screen">
    <!-- Top Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <!-- Mobile menu button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 rounded-md text-gray-500 hover:text-gray-600 hover:bg-gray-100 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div class="flex-shrink-0 flex items-center">
                        <svg class="h-8 w-8 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                        </svg>
                        <span class="ml-2 text-xl font-bold text-gray-900">PrintFlow</span>
                    </div>
                </div>
                <div class="hidden sm:ml-6 sm:flex sm:items-center space-x-4">
                    <button class="p-1 text-gray-400 hover:text-gray-500 focus:outline-none relative">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @if($pendingOrdersCount > 0)
                        <span class="absolute top-0 right-0 inline-block w-3 h-3 transform translate-x-1 -translate-y-1 bg-red-500 rounded-full"></span>
                        @endif
                    </button>
                    <div class="ml-3 relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                            <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-medium">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <span class="hidden md:inline-block text-sm font-medium">{{ auth()->user()->name }}</span>
                        </button>
                        <div x-show="open" @click.away="open = false" class="origin-top-right absolute right-0 mt-2 w-80 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50">
                            <div class="py-1">
                                <div class="px-4 py-2 text-sm text-gray-700 border-b">
                                    <div class="font-medium">{{ auth()->user()->name }}</div>
                                    <div class="text-xs text-gray-500">{{ ucfirst(auth()->user()->role) }}</div>
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sign out</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile menu -->
    <div class="md:hidden" x-data="{ mobileMenuOpen: false }" x-show="mobileMenuOpen" @click.away="mobileMenuOpen = false">
        <div class="pt-2 pb-3 space-y-1 bg-white shadow-md">
            <a href="{{ route('dashboard') }}" class="@if(request()->routeIs('dashboard')) bg-gray-100 text-gray-900 @else text-gray-600 hover:bg-gray-50 hover:text-gray-900 @endif block px-3 py-2 rounded-md text-base font-medium">
                Dashboard
            </a>
            <a href="{{ route('orders.index') }}" class="@if(request()->routeIs('orders.*')) bg-gray-100 text-gray-900 @else text-gray-600 hover:bg-gray-50 hover:text-gray-900 @endif block px-3 py-2 rounded-md text-base font-medium flex items-center justify-between">
                <span>Orders</span>
                @if($pendingOrdersCount > 0)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                    {{ $pendingOrdersCount }}
                </span>
                @endif
            </a>
            @can('viewAny', App\Models\Product::class)
            <a href="{{ route('products.index') }}" class="@if(request()->routeIs('products.*')) bg-gray-100 text-gray-900 @else text-gray-600 hover:bg-gray-50 hover:text-gray-900 @endif block px-3 py-2 rounded-md text-base font-medium">
                Products
            </a>
            @endcan
            @can('viewAny', App\Models\User::class)
            <a href="{{ route('users.index') }}" class="@if(request()->routeIs('users.*')) bg-gray-100 text-gray-900 @else text-gray-600 hover:bg-gray-50 hover:text-gray-900 @endif block px-3 py-2 rounded-md text-base font-medium">
                Users
            </a>
            @endcan
            @can('view', auth()->user())
            <a href="{{ route('reports.index') }}" class="@if(request()->routeIs('reports.*')) bg-gray-100 text-gray-900 @else text-gray-600 hover:bg-gray-50 hover:text-gray-900 @endif block px-3 py-2 rounded-md text-base font-medium">
                Reports
            </a>
            @endcan
        </div>
    </div>

    <!-- Sidebar and Content -->
    <div class="flex flex-1 overflow-hidden">
        <!-- Sidebar -->
        <div class="hidden md:flex md:flex-shrink-0 bg-indigo-700">
            <div class="flex flex-col w-64">
                <div class="flex-1 flex flex-col pt-5 pb-4 overflow-y-auto">
                    <nav class="flex-1 px-2 space-y-1">
                        <a href="{{ route('dashboard') }}" class="@if(request()->routeIs('dashboard')) bg-indigo-800 text-white @else text-indigo-100 hover:bg-indigo-600 hover:text-white @endif group flex items-center px-3 py-2 text-sm font-medium rounded-md">
                            <svg class="@if(request()->routeIs('dashboard')) text-indigo-300 @else text-indigo-200 group-hover:text-white @endif mr-3 flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Dashboard
                        </a>
                        <a href="{{ route('orders.index') }}" class="@if(request()->routeIs('orders.*')) bg-indigo-800 text-white @else text-indigo-100 hover:bg-indigo-600 hover:text-white @endif group flex items-center px-3 py-2 text-sm font-medium rounded-md">
                            <svg class="@if(request()->routeIs('orders.*')) text-indigo-300 @else text-indigo-200 group-hover:text-white @endif mr-3 flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            Orders
                            @if($pendingOrdersCount > 0)
                            <span class="ml-auto inline-block py-0.5 px-2 text-xs font-medium rounded-full bg-red-500 text-white">
                                {{ $pendingOrdersCount }}
                            </span>
                            @endif
                        </a>
                        @can('viewAny', App\Models\Product::class)
                        <a href="{{ route('products.index') }}" class="@if(request()->routeIs('products.*')) bg-indigo-800 text-white @else text-indigo-100 hover:bg-indigo-600 hover:text-white @endif group flex items-center px-3 py-2 text-sm font-medium rounded-md">
                            <svg class="@if(request()->routeIs('products.*')) text-indigo-300 @else text-indigo-200 group-hover:text-white @endif mr-3 flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            Products
                        </a>
                        @endcan
                        @can('viewAny', App\Models\User::class)
                        <a href="{{ route('users.index') }}" class="@if(request()->routeIs('users.*')) bg-indigo-800 text-white @else text-indigo-100 hover:bg-indigo-600 hover:text-white @endif group flex items-center px-3 py-2 text-sm font-medium rounded-md">
                            <svg class="@if(request()->routeIs('users.*')) text-indigo-300 @else text-indigo-200 group-hover:text-white @endif mr-3 flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            Users
                        </a>
                        @endcan
                        @can('view', auth()->user())
                        <a href="{{ route('reports.index') }}" class="@if(request()->routeIs('reports.*')) bg-indigo-800 text-white @else text-indigo-100 hover:bg-indigo-600 hover:text-white @endif group flex items-center px-3 py-2 text-sm font-medium rounded-md">
                            <svg class="@if(request()->routeIs('reports.*')) text-indigo-300 @else text-indigo-200 group-hover:text-white @endif mr-3 flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Reports
                        </a>
                        @endcan
                    </nav>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex flex-col flex-1 overflow-hidden">
            <main class="flex-1 relative overflow-y-auto focus:outline-none">
                <div class="py-6">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                            <h1 class="text-2xl font-semibold text-gray-900">@yield('title')</h1>
                            <div class="mt-4 md:mt-0 flex space-x-3">
                                @yield('header-actions')
                            </div>
                        </div>
                    </div>
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Notifications -->
    @if(session()->has('success'))
    <div class="fixed bottom-6 right-6 z-50" x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)">
        <div class="bg-emerald-500 text-white px-5 py-3 rounded-lg shadow-lg flex items-center space-x-3 max-w-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>{{ session('success') }}</div>
        </div>
    </div>
    @endif

    @if($errors->any()))
    <div class="fixed bottom-6 right-6 z-50" x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 5000)">
        <div class="bg-red-500 text-white px-5 py-3 rounded-lg shadow-lg flex items-start space-x-3 max-w-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div>
                <div class="font-medium">There were errors with your submission:</div>
                <ul class="list-disc list-inside text-sm space-y-1 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.8.2/dist/alpine.min.js" defer></script>
    @stack('scripts')
</body>
</html>
