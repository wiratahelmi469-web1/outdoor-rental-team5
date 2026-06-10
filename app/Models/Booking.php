<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'voucher_id',
        'booking_code',
        'type',
        'start_date',
        'end_date',
        'total_days',
        'subtotal',
        'discount_amount',
        'deposit_amount',
        'fine_amount',
        'grand_total',
        'status',
        'payment_status',
        'payment_method',
        'midtrans_snap_token',
        'midtrans_order_id',
        'guarantee_file',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    // Auto-generate booking code
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($booking) {
            $booking->booking_code = 'BKG-' . strtoupper(uniqid());
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }

    public function bookingItems()
    {
        return $this->hasMany(BookingItem::class);
    }

    public function returnItem()
    {
        return $this->hasOne(ReturnItem::class, 'booking_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Helper: hitung denda keterlambatan (100% harga harian per hari terlambat)
    public function calculateFine(): int
    {
        $deadline = $this->end_date->setTime(18, 0, 0);
        if (now()->lte($deadline)) return 0;

        $lateDays = (int) ceil(now()->diffInHours($deadline) / 24);
        $dailyTotal = $this->bookingItems->sum(fn($i) => $i->daily_price * $i->quantity);

        return $lateDays * $dailyTotal;
    }
}
