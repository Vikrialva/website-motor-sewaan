<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Motor extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'brand',
        'model',
        'year',
        'type_cc',
        'license_plate',
        'status',
        'photo',
        'documents',
        'base_price',
        'rejection_reason'
    ];

    protected $casts = [
        'documents' => 'json',
        'base_price' => 'decimal:2'
    ];

    protected $attributes = [
        'status' => 'pending'
    ];

    // Relationships
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function rentalRate()
    {
        return $this->hasOne(RentalRate::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function returns()
    {
        return $this->hasMany(Returns::class);
    }
}
