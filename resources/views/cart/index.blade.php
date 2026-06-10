@extends('layouts.app')
@section('title', 'Keranjang Belanja')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-gray-800 mb-8">🛒 Keranjang Belanja</h1>

    @if(empty($cart))
        <div class="bg-white rounded-2xl border border-gray-100 p-16 text-center shadow-sm">
            <div class="text-6xl mb-4">🛒</div>
            <h3 class="text-lg font-semibold text-gray-700">Keranjang kamu masih kosong</h3>
            <p class="text-gray-500 text-sm mt-2">Yuk, pilih alat outdoor yang kamu butuhkan!</p>
            <a href="{{ route('catalog.index') }}"
                class="inline-block mt-6 bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700 transition">
                Lihat Katalog
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- CART ITEMS --}}
            <div class="lg:col-span-2 space-y-4">
                @foreach($cart as $key => $item)
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex gap-4">
                        {{-- Gambar --}}
                        <div class="w-24 h-24 rounded-xl overflow-hidden bg-gray-100 shrink-0">
                            @if($item['image'])
                                <img src="{{ Storage::url($item['image']) }}"
                                    class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-3xl">🎒</div>
                            @endif
                        </div>

                        {{-- Detail --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-0.5 rounded-full">
                                        {{ $item['type'] === 'item' ? 'Alat' : 'Paket' }}
                                    </span>
                                    <h3 class="font-semibold text-gray-800 mt-1">{{ $item['name'] }}</h3>
                                </div>
                                <form method="POST" action="{{ route('cart.remove', $key) }}">
                                    @csrf @method('DELETE')
                                    <button class="text-red-400 hover:text-red-600 text-xl leading-none">×</button>
                                </form>
                            </div>

                            <div class="flex flex-wrap gap-3 mt-3 text-xs text-gray-500">
                                <span>📅 {{ \Carbon\Carbon::parse($item['start_date'])->format('d M Y') }}</span>
                                <span>→</span>
                                <span>{{ \Carbon\Carbon::parse($item['end_date'])->format('d M Y') }}</span>
                                <span>· {{ $item['days'] }} hari</span>
                                <span>· {{ $item['quantity'] }} unit</span>
                            </div>

                            <div class="flex items-center justify-between mt-3">
                                <span class="text-xs text-gray-400">
                                    Rp {{ number_format($item['daily_price'], 0, ',', '.') }}/hari
                                </span>
                                <span class="font-bold text-green-600">
                                    Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- ORDER SUMMARY --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 h-fit">
                <h3 class="font-bold text-gray-800 mb-5">Ringkasan Order</h3>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal ({{ count($cart) }} item)</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-orange-600">
                        <span>Deposit (50%)</span>
                        <span>Rp {{ number_format(ceil($total * 0.5), 0, ',', '.') }}</span>
                    </div>
                    <hr>
                    <div class="flex justify-between font-bold text-gray-800 text-base">
                        <span>Total Bayar</span>
                        <span class="text-green-600">
                            Rp {{ number_format($total + ceil($total * 0.5), 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <a href="{{ route('checkout') }}?from=cart"
                    class="block mt-6 text-center bg-green-600 text-white font-bold py-3 rounded-xl hover:bg-green-700 transition">
                    Lanjut ke Checkout →
                </a>

                <a href="{{ route('catalog.index') }}"
                    class="block mt-3 text-center text-sm text-gray-500 hover:text-green-600">
                    + Tambah alat lagi
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
