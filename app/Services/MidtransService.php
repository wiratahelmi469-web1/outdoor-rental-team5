<?php

namespace App\Services;

use App\Models\Booking;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    public function createSnapToken(Booking $booking): string
    {
        $params = [
            'transaction_details' => [
                'order_id'     => $booking->booking_code,
                'gross_amount' => (int) $booking->grand_total,
            ],
            'customer_details' => [
                'first_name' => $booking->user->name,
                'email'      => $booking->user->email,
                'phone'      => $booking->user->phone ?? '',
            ],
            'item_details' => $this->buildItemDetails($booking),
            'expiry' => [
                'unit'     => 'minutes',
                'duration' => 60,
            ],
        ];

        return Snap::getSnapToken($params);
    }

    private function buildItemDetails(Booking $booking): array
    {
        $items = [];

        foreach ($booking->bookingItems as $bi) {
            $product = $bi->item ?? $bi->package;
            $items[] = [
                'id'       => ($bi->item_id ? 'item-' : 'pkg-') . ($bi->item_id ?? $bi->package_id),
                'price'    => (int) ($bi->daily_price * $bi->quantity),
                'quantity' => (int) $bi->booking->total_days,
                'name'     => substr($product->name ?? 'Produk', 0, 50),
            ];
        }

        // Diskon voucher
        if ($booking->discount_amount > 0) {
            $items[] = [
                'id'       => 'discount',
                'price'    => -(int) $booking->discount_amount,
                'quantity' => 1,
                'name'     => 'Diskon Voucher',
            ];
        }

        // Deposit
        $items[] = [
            'id'       => 'deposit',
            'price'    => (int) $booking->deposit_amount,
            'quantity' => 1,
            'name'     => 'Deposit Jaminan (50%)',
        ];

        return $items;
    }
}
