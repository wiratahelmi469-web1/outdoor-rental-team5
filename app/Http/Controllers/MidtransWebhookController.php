<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Notification;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');

        try {
            $notification = new Notification();
        } catch (\Exception $e) {
            return response()->json(['message' => 'Invalid notification'], 400);
        }

        $orderId           = $notification->order_id;
        $transactionStatus = $notification->transaction_status;
        $fraudStatus       = $notification->fraud_status;
        $paymentType       = $notification->payment_type;

        $booking = Booking::where('booking_code', $orderId)->first();

        if (!$booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        // Proses status dari Midtrans
        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'challenge') {
                $booking->update([
                    'payment_status' => 'unpaid',
                    'status'         => 'pending_payment',
                ]);
            } elseif ($fraudStatus === 'accept') {
                $this->markAsPaid($booking, $paymentType);
            }
        } elseif ($transactionStatus === 'settlement') {
            $this->markAsPaid($booking, $paymentType);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $booking->update([
                'payment_status' => 'unpaid',
                'status'         => 'cancelled',
            ]);
        } elseif ($transactionStatus === 'pending') {
            $booking->update([
                'payment_status' => 'unpaid',
                'status'         => 'pending_payment',
            ]);
        }

        return response()->json(['message' => 'OK']);
    }

    private function markAsPaid(Booking $booking, string $paymentType): void
    {
        $booking->update([
            'payment_status' => 'paid',
            'payment_method' => $paymentType,
            'status'         => 'waiting_verification',
        ]);
    }
}
