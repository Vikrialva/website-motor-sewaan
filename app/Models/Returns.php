<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Returns extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'renter_id',
        'motor_id',
        'requested_at',
        'returned_at',
        'status',
        'return_notes',
        'admin_notes',
        'confirmed_by'
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    // Relationships
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function renter()
    {
        return $this->belongsTo(User::class, 'renter_id');
    }

    public function motor()
    {
        return $this->belongsTo(Motor::class);
    }

    public function confirmedBy()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}

