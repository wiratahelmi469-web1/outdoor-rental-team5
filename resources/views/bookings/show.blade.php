@extends('layouts.app')
@section('title', 'Detail Booking')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">

    <div class="flex items-center gap-3 mb-8">
        <a href="{{ route('bookings.index') }}" class="text-gray-400 hover:text-green-600">← Kembali</a>
        <h1 class="text-2xl font-bold text-gray-800">Detail Booking</h1>
    </div>

    @php
        $statusColors = [
            'pending_payment'      => 'bg-yellow-100 text-yellow-700',
            'waiting_verification' => 'bg-blue-100 text-blue-700',
            'confirmed'            => 'bg-indigo-100 text-indigo-700',
            'active'               => 'bg-green-100 text-green-700',
            'completed'            => 'bg-gray-100 text-gray-600',
            'cancelled'            => 'bg-red-100 text-red-600',
        ];
        $statusLabels = [
            'pending_payment'      => '⏳ Pending Payment',
            'waiting_verification' => '🔍 Menunggu Verifikasi Admin',
            'confirmed'            => '✅ Dikonfirmasi',
            'active'               => '🎒 Sedang Disewa',
            'completed'            => '🏁 Selesai',
            'cancelled'            => '❌ Dibatalkan',
        ];
    @endphp

    {{-- Status Banner --}}
    <div class="rounded-2xl p-4 mb-6 text-center font-semibold {{ $statusColors[$booking->status] ?? 'bg-gray-100' }}">
        {{ $statusLabels[$booking->status] ?? $booking->status }}
    </div>

    <div class="space-y-5">

        {{-- Info Booking --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="font-bold text-gray-800 mb-4">📄 Informasi Booking</h3>
            <dl class="grid grid-cols-2 gap-3 text-sm">
                <dt class="text-gray-500">Kode Booking</dt>
                <dd class="font-mono font-bold text-gray-800">{{ $booking->booking_code }}</dd>

                <dt class="text-gray-500">Tanggal Sewa</dt>
                <dd>{{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}
                    → {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}
                    ({{ $booking->total_days }} hari)
                </dd>

                <dt class="text-gray-500">Status Pembayaran</dt>
                <dd>
                    @if($booking->payment_status === 'paid')
                        <span class="text-green-600 font-semibold">✅ Lunas</span>
                    @elseif($booking->payment_status === 'refunded')
                        <span class="text-blue-600 font-semibold">↩️ Dikembalikan</span>
                    @else
                        <span class="text-red-600 font-semibold">❌ Belum Bayar</span>
                    @endif
                </dd>

                @if($booking->notes)
                    <dt class="text-gray-500">Catatan</dt>
                    <dd>{{ $booking->notes }}</dd>
                @endif
            </dl>
        </div>

        {{-- Item yang Disewa --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="font-bold text-gray-800 mb-4">📦 Item Disewa</h3>
            <div class="space-y-3">
                @foreach($booking->bookingItems as $bi)
                    <div class="flex gap-4 pb-3 border-b border-gray-100 last:border-0 last:pb-0">
                        <div class="w-14 h-14 rounded-xl bg-gray-100 overflow-hidden shrink-0">
                            @php $product = $bi->item ?? $bi->package; @endphp
                            @if($product && $product->image)
                                <img src="{{ Storage::url($product->image) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-2xl">🎒</div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-sm text-gray-800">
                                {{ $product ? $product->name : '-' }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $bi->quantity }} unit ×
                                Rp {{ number_format($bi->daily_price, 0, ',', '.') }}/hari
                            </p>
                        </div>
                        <p class="font-bold text-green-600 text-sm shrink-0">
                            Rp {{ number_format($bi->subtotal, 0, ',', '.') }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Rincian Pembayaran --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="font-bold text-gray-800 mb-4">💰 Rincian Pembayaran</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal Sewa</span>
                    <span>Rp {{ number_format($booking->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($booking->discount_amount > 0)
                    <div class="flex justify-between text-green-600">
                        <span>Diskon Voucher</span>
                        <span>- Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-orange-600">
                    <span>Deposit (50%)</span>
                    <span>Rp {{ number_format($booking->deposit_amount, 0, ',', '.') }}</span>
                </div>
                @if($booking->fine_amount > 0)
                    <div class="flex justify-between text-red-600">
                        <span>Denda Keterlambatan</span>
                        <span>Rp {{ number_format($booking->fine_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <hr>
                <div class="flex justify-between font-bold text-base">
                    <span>Total Bayar</span>
                    <span class="text-green-600">Rp {{ number_format($booking->grand_total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Info Pengembalian (jika ada) --}}
        @if($booking->returnItem)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-bold text-gray-800 mb-4">↩️ Info Pengembalian</h3>
                <dl class="grid grid-cols-2 gap-3 text-sm">
                    <dt class="text-gray-500">Waktu Kembali</dt>
                    <dd>{{ \Carbon\Carbon::parse($booking->returnItem->returned_at)->format('d M Y, H:i') }}</dd>

                    <dt class="text-gray-500">Kondisi</dt>
                    <dd>
                        @if($booking->returnItem->condition === 'good') ✅ Baik
                        @elseif($booking->returnItem->condition === 'damaged') ⚠️ Rusak
                        @else ❌ Hilang
                        @endif
                    </dd>

                    @if($booking->returnItem->fine_charged > 0)
                        <dt class="text-gray-500">Denda</dt>
                        <dd class="text-red-600 font-semibold">
                            Rp {{ number_format($booking->returnItem->fine_charged, 0, ',', '.') }}
                        </dd>
                    @endif

                    <dt class="text-gray-500">Deposit Kembali</dt>
                    <dd class="text-green-600 font-semibold">
                        Rp {{ number_format($booking->returnItem->deposit_refunded, 0, ',', '.') }}
                    </dd>

                    @if($booking->returnItem->admin_notes)
                        <dt class="text-gray-500">Catatan Admin</dt>
                        <dd>{{ $booking->returnItem->admin_notes }}</dd>
                    @endif
                </dl>
            </div>
        @endif

    </div>
</div>
@endsection
