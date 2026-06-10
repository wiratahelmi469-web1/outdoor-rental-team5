<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'OutdoorRent') }} - @yield('title', 'Sewa Alat Outdoor')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    {{-- NAVBAR --}}
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-xl text-green-600">
                    🏕️ OutdoorRent
                </a>

                {{-- Menu Tengah --}}
                <div class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="{{ route('home') }}"
                       class="hover:text-green-600 {{ request()->routeIs('home') ? 'text-green-600' : 'text-gray-600' }}">
                        Beranda
                    </a>
                    <a href="{{ route('catalog.index') }}"
                       class="hover:text-green-600 {{ request()->routeIs('catalog.*') ? 'text-green-600' : 'text-gray-600' }}">
                        Katalog
                    </a>
                    <a href="{{ route('packages.index') }}"
                       class="hover:text-green-600 {{ request()->routeIs('packages.*') ? 'text-green-600' : 'text-gray-600' }}">
                        Paket
                    </a>
                </div>

                {{-- Menu Kanan --}}
                <div class="flex items-center gap-3">
                    @auth
                        {{-- Keranjang --}}
                        <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-600 hover:text-green-600">
                            🛒
                            @if(session()->has('cart') && count(session('cart')) > 0)
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                    {{ count(session('cart')) }}
                                </span>
                            @endif
                        </a>

                        {{-- Dropdown User --}}
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-green-600">
                                👤 {{ Auth::user()->name }}
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50">
                                <a href="{{ route('bookings.index') }}"
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-600">
                                    📋 Booking Saya
                                </a>
                                <hr class="my-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                        🚪 Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-sm font-medium text-gray-600 hover:text-green-600">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="bg-green-600 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-green-700 transition">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 mt-4 w-full">
            <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg flex items-center gap-2">
                ✅ {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 mt-4 w-full">
            <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg flex items-center gap-2">
                ❌ {{ session('error') }}
            </div>
        </div>
    @endif

    {{-- KONTEN UTAMA --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-gray-800 text-gray-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 py-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-white font-bold text-lg mb-3">🏕️ OutdoorRent</h3>
                    <p class="text-sm">Platform sewa alat outdoor terpercaya. Lengkap, mudah, dan terjangkau.</p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3">Navigasi</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white">Beranda</a></li>
                        <li><a href="{{ route('catalog.index') }}" class="hover:text-white">Katalog Alat</a></li>
                        <li><a href="{{ route('packages.index') }}" class="hover:text-white">Paket Outdoor</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3">Kontak</h4>
                    <ul class="space-y-2 text-sm">
                        <li>📧 info@outdoorrent.id</li>
                        <li>📱 0812-3456-7890</li>
                        <li>📍 Cibinong, Jawa Barat</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-sm">
                © {{ date('Y') }} OutdoorRent. All rights reserved.
            </div>
        </div>
    </footer>

    {{-- Alpine.js untuk dropdown --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
