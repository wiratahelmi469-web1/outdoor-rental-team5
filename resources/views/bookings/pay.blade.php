@extends('layouts.app')
@section('title', 'Pembayaran')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-16 text-center">

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-10">
        <div class="text-6xl mb-4">💳</div>
        <h1 class="text-2xl font-bold text-gray-800">Selesaikan Pembayaran</h1>
        <p class="text-gray-500 mt-2">Kode Booking: <span class="font-mono font-bold">{{ $booking->booking_code }}</span></p>

        <div class="bg-gray-50 rounded-xl p-5 my-6 text-left space-y-2 text-sm">
            <div class="flex justify-between text-gray-600">
                <span>Subtotal Sewa</span>
                <span>Rp {{ number_format($booking->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($booking->discount_amount > 0)
                <div class="flex justify-between text-green-600">
                    <span>Diskon</span>
                    <span>- Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between text-orange-600">
                <span>Deposit (50%)</span>
                <span>Rp {{ number_format($booking->deposit_amount, 0, ',', '.') }}</span>
            </div>
            <hr>
            <div class="flex justify-between font-bold text-base">
                <span>Total Bayar</span>
                <span class="text-green-600">Rp {{ number_format($booking->grand_total, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6 text-sm text-yellow-800">
            ⏰ Selesaikan pembayaran dalam <span id="countdown" class="font-bold">60:00</span> menit
        </div>

        <button id="pay-button"
            class="w-full bg-green-600 text-white font-bold py-4 rounded-xl hover:bg-green-700 transition text-lg">
            💳 Bayar Sekarang
        </button>

        <p class="text-xs text-gray-400 mt-4">
            Powered by Midtrans · Transaksi aman & terenkripsi
        </p>
    </div>
</div>

{{-- Midtrans Snap JS --}}
<script src="{{ config('midtrans.snap_url') }}"
        data-client-key="{{ config('midtrans.client_key') }}"></script>

<script>
document.getElementById('pay-button').addEventListener('click', function () {
    snap.pay('{{ $booking->midtrans_snap_token }}', {
        onSuccess: function(result) {
            window.location.href = '{{ route('bookings.show', $booking->booking_code) }}?status=success';
        },
        onPending: function(result) {
            window.location.href = '{{ route('bookings.show', $booking->booking_code) }}?status=pending';
        },
        onError: function(result) {
            alert('Pembayaran gagal. Silakan coba lagi.');
        },
        onClose: function() {
            // User tutup popup tanpa bayar
        }
    });
});

// Countdown 60 menit
let totalSeconds = 60 * 60;
const countdownEl = document.getElementById('countdown');
const timer = setInterval(() => {
    totalSeconds--;
    if (totalSeconds <= 0) {
        clearInterval(timer);
        countdownEl.textContent = '00:00';
        return;
    }
    const m = String(Math.floor(totalSeconds / 60)).padStart(2, '0');
    const s = String(totalSeconds % 60).padStart(2, '0');
    countdownEl.textContent = m + ':' + s;
}, 1000);
</script>
@endsection
