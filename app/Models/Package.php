<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Package extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'daily_price',
        'package_stock',
        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($package) {
            $package->slug = Str::slug($package->name);
        });
    }

    // Relationships
    public function items()
    {
        return $this->belongsToMany(Item::class, 'package_items')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }

    public function bookingItems()
    {
        return $this->hasMany(BookingItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Helper: cek ketersediaan paket pada rentang tanggal
    public function isAvailable($startDate, $endDate, $quantity = 1): bool
    {
        $booked = BookingItem::where('package_id', $this->id)
            ->whereHas('booking', function ($q) use ($startDate, $endDate) {
                $q->whereIn('status', ['confirmed', 'active'])
                  ->where('start_date', '<=', $endDate)
                  ->where('end_date', '>=', $startDate);
            })
            ->sum('quantity');

        return ($this->package_stock - $booked) >= $quantity;
    }
}
