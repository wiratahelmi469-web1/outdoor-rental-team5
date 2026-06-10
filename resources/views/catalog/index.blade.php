@extends('layouts.app')
@section('title', 'Katalog Alat')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Katalog Alat Outdoor</h1>
        <p class="text-gray-500 mt-1">Temukan alat outdoor yang kamu butuhkan</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">

        {{-- SIDEBAR FILTER --}}
        <aside class="lg:w-64 shrink-0">
            <form method="GET" action="{{ route('catalog.index') }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 space-y-6">

                {{-- Search --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">🔍 Cari Alat</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                        placeholder="Nama alat...">
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">🏷️ Kategori</label>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 text-sm cursor-pointer">
                            <input type="radio" name="category" value=""
                                {{ !request('category') ? 'checked' : '' }} class="text-green-600">
                            <span>Semua Kategori</span>
                        </label>
                        @foreach($categories as $cat)
                            <label class="flex items-center gap-2 text-sm cursor-pointer">
                                <input type="radio" name="category" value="{{ $cat->slug }}"
                                    {{ request('category') === $cat->slug ? 'checked' : '' }}
                                    class="text-green-600">
                                <span>{{ $cat->name }}</span>
                                <span class="text-gray-400 text-xs">({{ $cat->items_count }})</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Sort --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">↕️ Urutkan</label>
                    <select name="sort"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Nama A-Z</option>
                    </select>
                </div>

                <button type="submit"
                    class="w-full bg-green-600 text-white font-semibold py-2 rounded-lg hover:bg-green-700 transition text-sm">
                    Terapkan Filter
                </button>

                @if(request()->hasAny(['search', 'category', 'sort']))
                    <a href="{{ route('catalog.index') }}"
                        class="block text-center text-sm text-gray-500 hover:text-red-500">
                        ✕ Reset Filter
                    </a>
                @endif
            </form>
        </aside>

        {{-- PRODUCT GRID --}}
        <div class="flex-1">
            {{-- Result Info --}}
            <div class="flex items-center justify-between mb-5">
                <p class="text-sm text-gray-500">
                    Menampilkan <span class="font-semibold text-gray-800">{{ $items->total() }}</span> alat
                </p>
            </div>

            @if($items->isEmpty())
                <div class="bg-white rounded-2xl border border-gray-100 p-16 text-center">
                    <div class="text-6xl mb-4">😔</div>
                    <p class="text-gray-500">Tidak ada alat yang ditemukan.</p>
                    <a href="{{ route('catalog.index') }}" class="text-green-600 text-sm mt-2 inline-block hover:underline">
                        Reset pencarian
                    </a>
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-5">
                    @foreach($items as $item)
                        <a href="{{ route('catalog.show', $item->slug) }}"
                            class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden hover:shadow-md hover:-translate-y-1 transition-all group">
                            <div class="aspect-square overflow-hidden bg-gray-50">
                                @if($item->image)
                                    <img src="{{ Storage::url($item->image) }}" alt="{{ $item->name }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-5xl">🎒</div>
                                @endif
                            </div>
                            <div class="p-4">
                                <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-0.5 rounded-full">
                                    {{ $item->category->name }}
                                </span>
                                <h3 class="text-sm font-semibold text-gray-800 mt-2 line-clamp-2">{{ $item->name }}</h3>
                                <p class="text-green-600 font-bold mt-2 text-sm">
                                    Rp {{ number_format($item->daily_price, 0, ',', '.') }}
                                    <span class="text-gray-400 font-normal text-xs">/hari</span>
                                </p>
                                <div class="mt-2">
                                    @if($item->stock > 2)
                                        <span class="text-xs text-green-600 bg-green-50 px-2 py-0.5 rounded-full">
                                            ✅ Tersedia
                                        </span>
                                    @elseif($item->stock > 0)
                                        <span class="text-xs text-orange-600 bg-orange-50 px-2 py-0.5 rounded-full">
                                            ⚠️ Stok terbatas
                                        </span>
                                    @else
                                        <span class="text-xs text-red-600 bg-red-50 px-2 py-0.5 rounded-full">
                                            ❌ Habis
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-8">
                    {{ $items->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
