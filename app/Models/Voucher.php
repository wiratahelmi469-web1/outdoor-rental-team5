<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'code',
        'discount_type',
        'discount_value',
        'min_order',
        'max_uses',
        'used_count',
        'valid_from',
        'valid_until',
        'is_active',
    ];

    protected $casts = [
        'valid_from'  => 'date',
        'valid_until' => 'date',
        'is_active'   => 'boolean',
    ];

    // Relationships
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Helper: hitung diskon berdasarkan subtotal
    public function calculateDiscount(int $subtotal): int
    {
        if ($this->discount_type === 'percent') {
            return (int) round($subtotal * $this->discount_value / 100);
        }
        return (int) $this->discount_value;
    }

    // Helper: cek apakah voucher masih valid
    public function isValid(int $subtotal): bool
    {
        return $this->is_active
            && now()->between($this->valid_from, $this->valid_until)
            && $this->used_count < $this->max_uses
            && $subtotal >= $this->min_order;
    }
}
