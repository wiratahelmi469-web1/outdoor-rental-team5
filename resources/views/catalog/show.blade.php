@extends('layouts.app')
@section('title', $item->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">

    {{-- Breadcrumb --}}
    <nav class="text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-green-600">Beranda</a>
        <span class="mx-2">/</span>
        <a href="{{ route('catalog.index') }}" class="hover:text-green-600">Katalog</a>
        <span class="mx-2">/</span>
        <span class="text-gray-800">{{ $item->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">

        {{-- Foto --}}
        <div class="bg-gray-100 rounded-2xl overflow-hidden aspect-square">
            @if($item->image)
                <img src="{{ Storage::url($item->image) }}" alt="{{ $item->name }}"
                    class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-9xl">🎒</div>
            @endif
        </div>

        {{-- Info & Form Booking --}}
        <div class="space-y-6">
            <div>
                <span class="text-sm font-medium text-green-600 bg-green-50 px-3 py-1 rounded-full">
                    {{ $item->category->name }}
                </span>
                <h1 class="text-3xl font-bold text-gray-800 mt-3">{{ $item->name }}</h1>
                <p class="text-4xl font-extrabold text-green-600 mt-2">
                    Rp {{ number_format($item->daily_price, 0, ',', '.') }}
                    <span class="text-lg text-gray-400 font-normal">/hari</span>
                </p>
            </div>

            @if($item->description)
                <p class="text-gray-600 leading-relaxed">{{ $item->description }}</p>
            @endif

            <div class="flex items-center gap-4 text-sm text-gray-600">
                @if($item->weight)
                    <span class="flex items-center gap-1">⚖️ {{ $item->weight }} kg</span>
                @endif
                <span class="flex items-center gap-1">📦 Stok: {{ $item->stock }} unit</span>
            </div>

            {{-- FORM BOOKING --}}
            <div class="bg-gray-50 rounded-2xl p-6 space-y-4 border border-gray-200">
                <h3 class="font-bold text-gray-800">📅 Pilih Tanggal Sewa</h3>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Mulai</label>
                        <input type="date" id="start_date" name="start_date"
                            min="{{ date('Y-m-d') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Selesai</label>
                        <input type="date" id="end_date" name="end_date"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Jumlah Unit</label>
                    <input type="number" id="quantity" value="1" min="1" max="{{ $item->stock }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>

                {{-- Kalkulasi harga otomatis --}}
                <div id="price_calc" class="hidden bg-white rounded-xl p-4 border border-green-200 space-y-2 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Durasi</span>
                        <span id="calc_days" class="font-medium">-</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span id="calc_subtotal" class="font-medium">-</span>
                    </div>
                    <div class="flex justify-between text-orange-600">
                        <span>Deposit (50%)</span>
                        <span id="calc_deposit" class="font-medium">-</span>
                    </div>
                    <hr>
                    <div class="flex justify-between text-green-700 font-bold">
                        <span>Total Bayar</span>
                        <span id="calc_total">-</span>
                    </div>
                </div>

                @auth
                    <div class="grid grid-cols-2 gap-3">
                        {{-- Tambah ke Keranjang --}}
                        <form id="form_cart" method="POST" action="{{ route('cart.add') }}">
                            @csrf
                            <input type="hidden" name="type" value="item">
                            <input type="hidden" name="id" value="{{ $item->id }}">
                            <input type="hidden" name="start_date" id="cart_start">
                            <input type="hidden" name="end_date" id="cart_end">
                            <input type="hidden" name="quantity" id="cart_qty">
                            <button type="submit"
                                class="w-full border-2 border-green-600 text-green-600 font-semibold py-3 rounded-xl hover:bg-green-50 transition text-sm">
                                🛒 Keranjang
                            </button>
                        </form>

                        {{-- Sewa Sekarang --}}
                        <form id="form_direct" method="GET" action="{{ route('checkout') }}">
                            <input type="hidden" name="type" value="item">
                            <input type="hidden" name="id" value="{{ $item->id }}">
                            <input type="hidden" name="start_date" id="direct_start">
                            <input type="hidden" name="end_date" id="direct_end">
                            <input type="hidden" name="quantity" id="direct_qty">
                            <button type="submit"
                                class="w-full bg-green-600 text-white font-semibold py-3 rounded-xl hover:bg-green-700 transition text-sm">
                                ⚡ Sewa Sekarang
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                        class="block text-center bg-green-600 text-white font-semibold py-3 rounded-xl hover:bg-green-700 transition">
                        Login untuk Menyewa
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>

<script>
const dailyPrice  = {{ $item->daily_price }};
const bookedDates = @json($bookedDates);

const startInput = document.getElementById('start_date');
const endInput   = document.getElementById('end_date');
const qtyInput   = document.getElementById('quantity');

function updateCalc() {
    const start = new Date(startInput.value);
    const end   = new Date(endInput.value);

    if (!startInput.value || !endInput.value || end <= start) return;

    // Cek apakah ada tanggal yang sudah terbooking
    let blocked = false;
    let d = new Date(start);
    while (d <= end) {
        const fmt = d.toISOString().split('T')[0];
        if (bookedDates.includes(fmt)) { blocked = true; break; }
        d.setDate(d.getDate() + 1);
    }

    if (blocked) {
        alert('Tanggal yang dipilih sudah terbooking. Silakan pilih tanggal lain.');
        endInput.value = '';
        return;
    }

    const days     = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
    const qty      = parseInt(qtyInput.value) || 1;
    const subtotal = dailyPrice * days * qty;
    const deposit  = Math.ceil(subtotal * 0.5);
    const total    = subtotal + deposit;

    document.getElementById('calc_days').textContent     = days + ' hari';
    document.getElementById('calc_subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
    document.getElementById('calc_deposit').textContent  = 'Rp ' + deposit.toLocaleString('id-ID');
    document.getElementById('calc_total').textContent    = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('price_calc').classList.remove('hidden');

    // Sync ke form hidden
    ['cart_start','direct_start'].forEach(id => document.getElementById(id).value = startInput.value);
    ['cart_end','direct_end'].forEach(id => document.getElementById(id).value = endInput.value);
    ['cart_qty','direct_qty'].forEach(id => document.getElementById(id).value = qty);
}

startInput.addEventListener('change', () => {
    endInput.min = startInput.value;
    updateCalc();
});
endInput.addEventListener('change', updateCalc);
qtyInput.addEventListener('change', updateCalc);
</script>
@endsection
