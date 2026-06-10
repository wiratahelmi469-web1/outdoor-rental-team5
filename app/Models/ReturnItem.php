<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnItem extends Model
{
    protected $table = 'returns'; // nama tabel di DB adalah 'returns'

    protected $fillable = [
        'booking_id',
        'processed_by',
        'returned_at',
        'condition',
        'admin_notes',
        'fine_charged',
        'deposit_refunded',
    ];

    protected $casts = [
        'returned_at' => 'datetime',
    ];

    // Relationships
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
