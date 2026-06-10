@extends('layouts.app')
@section('title', 'Booking Saya')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-gray-800 mb-8">📋 Booking Saya</h1>

    @if($bookings->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 p-16 text-center shadow-sm">
            <div class="text-6xl mb-4">📭</div>
            <p class="text-gray-500">Belum ada booking.</p>
            <a href="{{ route('catalog.index') }}"
               class="inline-block mt-4 bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700 transition">
                Mulai Sewa
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($bookings as $booking)
                <a href="{{ route('bookings.show', $booking->booking_code) }}"
                   class="block bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:shadow-md transition">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="font-mono text-sm font-bold text-gray-700">{{ $booking->booking_code }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}
                                → {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}
                            </p>
                            <p class="text-sm text-gray-600 mt-1">
                                {{ $booking->bookingItems->count() }} item ·
                                <span class="font-semibold text-green-600">
                                    Rp {{ number_format($booking->grand_total, 0, ',', '.') }}
                                </span>
                            </p>
                        </div>
                        <div class="text-right shrink-0">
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
                                    'pending_payment'      => 'Pending Payment',
                                    'waiting_verification' => 'Menunggu Verifikasi',
                                    'confirmed'            => 'Dikonfirmasi',
                                    'active'               => 'Aktif',
                                    'completed'            => 'Selesai',
                                    'cancelled'            => 'Dibatalkan',
                                ];
                            @endphp
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$booking->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $statusLabels[$booking->status] ?? $booking->status }}
                            </span>
                            <p class="text-xs text-gray-400 mt-1">
                                {{ $booking->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $bookings->links() }}
        </div>
    @endif
</div>
@endsection
