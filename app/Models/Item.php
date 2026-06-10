<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Item extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'daily_price',
        'stock',
        'weight',
        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($item) {
            $item->slug = Str::slug($item->name);
        });
    }

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function packages()
    {
        return $this->belongsToMany(Package::class, 'package_items')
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

    // Helper: cek ketersediaan stok pada rentang tanggal
    public function isAvailable($startDate, $endDate, $quantity = 1): bool
    {
        $booked = BookingItem::where('item_id', $this->id)
            ->whereHas('booking', function ($q) use ($startDate, $endDate) {
                $q->whereIn('status', ['confirmed', 'active'])
                  ->where('start_date', '<=', $endDate)
                  ->where('end_date', '>=', $startDate);
            })
            ->sum('quantity');

        return ($this->stock - $booked) >= $quantity;
    }
}
