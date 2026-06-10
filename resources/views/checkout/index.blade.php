@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-gray-800 mb-8">💳 Checkout</h1>

    <form method="POST" action="{{ route('checkout.store') }}"
          enctype="multipart/form-data"
          class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf
        <input type="hidden" name="from" value="{{ request('from') }}">

        {{-- KIRI: Detail Item & Form --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Daftar Item --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-bold text-gray-800 mb-4">📦 Item yang Disewa</h3>
                <div class="space-y-4">
                    @foreach($cartItems as $item)
                        <div class="flex gap-4 pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                            <div class="w-16 h-16 rounded-xl overflow-hidden bg-gray-100 shrink-0">
                                @if($item['image'])
                                    <img src="{{ Storage::url($item['image']) }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-2xl">🎒</div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800 text-sm">{{ $item['name'] }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    {{ \Carbon\Carbon::parse($item['start_date'])->format('d M Y') }}
                                    → {{ \Carbon\Carbon::parse($item['end_date'])->format('d M Y') }}
                                    · {{ $item['days'] }} hari · {{ $item['quantity'] }} unit
                                </p>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="font-bold text-green-600 text-sm">
                                    Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Upload Jaminan --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-bold text-gray-800 mb-1">🪪 Upload Dokumen Jaminan</h3>
                <p class="text-xs text-gray-500 mb-4">Upload KTP atau KTM sebagai jaminan sewa (JPG/PNG/PDF, maks 2MB)</p>
                <input type="file" name="guarantee_file" accept=".jpg,.jpeg,.png,.pdf"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 @error('guarantee_file') border-red-400 @enderror">
                @error('guarantee_file')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Voucher --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-bold text-gray-800 mb-3">🎟️ Kode Voucher (Opsional)</h3>
                <div class="flex gap-3">
                    <input type="text" name="voucher_code" value="{{ old('voucher_code') }}"
                        placeholder="Masukkan kode voucher"
                        class="flex-1 border border-gray-300 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 uppercase">
                </div>
                @if(session('error'))
                    <p class="text-red-500 text-xs mt-2">{{ session('error') }}</p>
                @endif
            </div>

            {{-- Catatan --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-bold text-gray-800 mb-3">📝 Catatan (Opsional)</h3>
                <textarea name="notes" rows="3" placeholder="Catatan tambahan untuk admin..."
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 resize-none">{{ old('notes') }}</textarea>
            </div>
        </div>

        {{-- KANAN: Ringkasan & Tombol Bayar --}}
        <div class="h-fit sticky top-24">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
                <h3 class="font-bold text-gray-800">Ringkasan Pembayaran</h3>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal Sewa</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-orange-600">
                        <span>Deposit (50%)</span>
                        <span>Rp {{ number_format($deposit, 0, ',', '.') }}</span>
                    </div>
                    <div class="bg-orange-50 rounded-lg p-3 text-xs text-orange-700">
                        💡 Deposit dikembalikan setelah barang kembali dalam kondisi baik.
                    </div>
                    <hr>
                    <div class="flex justify-between font-bold text-base">
                        <span>Total Bayar</span>
                        <span class="text-green-600">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-green-600 text-white font-bold py-3 rounded-xl hover:bg-green-700 transition mt-2">
                    ✅ Konfirmasi Booking
                </button>

                <p class="text-xs text-gray-400 text-center">
                    Dengan menekan tombol di atas, kamu menyetujui syarat & ketentuan sewa.
                </p>
            </div>
        </div>
    </form>
</div>
@endsection
