@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

{{-- HERO SECTION --}}
<section class="bg-gradient-to-br from-green-700 via-green-600 to-emerald-500 text-white">
    <div class="max-w-7xl mx-auto px-4 py-24 flex flex-col md:flex-row items-center gap-10">
        <div class="flex-1">
            <span class="bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">
                Platform Sewa Alat Outdoor #1
            </span>
            <h1 class="text-4xl md:text-5xl font-extrabold mt-4 leading-tight">
                Petualangan Seru<br>Tanpa Beli Alat Mahal
            </h1>
            <p class="mt-4 text-green-100 text-lg max-w-lg">
                Sewa tenda, carrier, sleeping bag, dan ratusan alat outdoor lainnya dengan harga terjangkau. Mudah, cepat, dan terpercaya.
            </p>
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('catalog.index') }}"
                   class="bg-white text-green-700 font-bold px-6 py-3 rounded-xl hover:bg-green-50 transition shadow-lg">
                    🔍 Lihat Katalog
                </a>
                <a href="{{ route('packages.index') }}"
                   class="border-2 border-white text-white font-bold px-6 py-3 rounded-xl hover:bg-white/10 transition">
                    🎒 Lihat Paket
                </a>
            </div>
        </div>
        <div class="flex-1 text-center text-9xl hidden md:block">
            🏕️
        </div>
    </div>
</section>

{{-- STATS --}}
<section class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
        <div>
            <div class="text-3xl font-bold text-green-600">500+</div>
            <div class="text-sm text-gray-500 mt-1">Unit Alat Tersedia</div>
        </div>
        <div>
            <div class="text-3xl font-bold text-green-600">1.2K+</div>
            <div class="text-sm text-gray-500 mt-1">Transaksi Berhasil</div>
        </div>
        <div>
            <div class="text-3xl font-bold text-green-600">50+</div>
            <div class="text-sm text-gray-500 mt-1">Jenis Alat</div>
        </div>
        <div>
            <div class="text-3xl font-bold text-green-600">4.9⭐</div>
            <div class="text-sm text-gray-500 mt-1">Rating Kepuasan</div>
        </div>
    </div>
</section>

{{-- FEATURED ITEMS --}}
<section class="max-w-7xl mx-auto px-4 py-16">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Alat Populer</h2>
            <p class="text-gray-500 text-sm mt-1">Paling banyak disewa oleh petualang</p>
        </div>
        <a href="{{ route('catalog.index') }}"
           class="text-green-600 font-medium text-sm hover:underline">
            Lihat Semua →
        </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @forelse($featuredItems as $item)
            <a href="{{ route('catalog.show', $item->slug) }}"
               class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md hover:-translate-y-1 transition-all group">
                <div class="aspect-square overflow-hidden bg-gray-100">
                    @if($item->image)
                        <img src="{{ Storage::url($item->image) }}"
                             alt="{{ $item->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-5xl">🎒</div>
                    @endif
                </div>
                <div class="p-4">
                    <span class="text-xs text-green-600 font-medium bg-green-50 px-2 py-0.5 rounded-full">
                        {{ $item->category->name }}
                    </span>
                    <h3 class="font-semibold text-gray-800 mt-2 text-sm line-clamp-2">{{ $item->name }}</h3>
                    <p class="text-green-600 font-bold mt-2">
                        Rp {{ number_format($item->daily_price, 0, ',', '.') }}
                        <span class="text-gray-400 font-normal text-xs">/hari</span>
                    </p>
                </div>
            </a>
        @empty
            <div class="col-span-4 text-center py-12 text-gray-400">
                Belum ada item tersedia
            </div>
        @endforelse
    </div>
</section>

{{-- FEATURED PACKAGES --}}
<section class="bg-green-50 py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Paket Outdoor</h2>
                <p class="text-gray-500 text-sm mt-1">Hemat lebih banyak dengan paket bundling</p>
            </div>
            <a href="{{ route('packages.index') }}"
               class="text-green-600 font-medium text-sm hover:underline">
                Lihat Semua →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($featuredPackages as $package)
                <a href="{{ route('packages.show', $package->slug) }}"
                   class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md hover:-translate-y-1 transition-all group">
                    <div class="h-48 overflow-hidden bg-gray-100">
                        @if($package->image)
                            <img src="{{ Storage::url($package->image) }}"
                                 alt="{{ $package->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-6xl">🏕️</div>
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-gray-800">{{ $package->name }}</h3>
                        <p class="text-gray-500 text-sm mt-1 line-clamp-2">{{ $package->description }}</p>
                        <div class="flex items-center justify-between mt-4">
                            <div>
                                <span class="text-green-600 font-bold text-lg">
                                    Rp {{ number_format($package->daily_price, 0, ',', '.') }}
                                </span>
                                <span class="text-gray-400 text-xs">/hari</span>
                            </div>
                            <span class="bg-green-100 text-green-700 text-xs font-medium px-3 py-1 rounded-full">
                                {{ $package->items->count() }} item
                            </span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-3 text-center py-12 text-gray-400">
                    Belum ada paket tersedia
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- HOW IT WORKS --}}
<section class="max-w-7xl mx-auto px-4 py-16">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-12">Cara Sewa, Mudah & Cepat</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
        @foreach([
            ['🔍', 'Pilih Alat', 'Cari dan pilih alat outdoor yang kamu butuhkan dari katalog'],
            ['📅', 'Tentukan Tanggal', 'Isi tanggal mulai dan selesai sewa sesuai jadwal kegiatanmu'],
            ['💳', 'Bayar & Upload KTP', 'Lakukan pembayaran dan upload KTP/KTM sebagai jaminan'],
            ['🎒', 'Ambil & Petualang!', 'Ambil alat di toko atau minta dikirim, lalu berangkat!'],
        ] as $i => [$icon, $title, $desc])
            <div class="flex flex-col items-center">
                <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center text-3xl mb-4">
                    {{ $icon }}
                </div>
                <div class="w-6 h-6 bg-green-600 text-white text-xs font-bold rounded-full flex items-center justify-center mb-3">
                    {{ $i + 1 }}
                </div>
                <h3 class="font-semibold text-gray-800">{{ $title }}</h3>
                <p class="text-gray-500 text-sm mt-2">{{ $desc }}</p>
            </div>
        @endforeach
    </div>
</section>

@endsection
