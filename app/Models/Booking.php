<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'renter_id',
        'motor_id',
        'start_date',
        'end_date',
        'duration_type',
        'price',
        'status'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'price' => 'decimal:2'
    ];

    // Relationships
    public function renter()
    {
        return $this->belongsTo(User::class, 'renter_id');
    }

    public function motor()
    {
        return $this->belongsTo(Motor::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function revenueSharing()
    {
        return $this->hasOne(RevenueSharing::class);
    }

    public function returns()
    {
        return $this->hasOne(Returns::class);
    }
}
