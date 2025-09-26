<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RevenueSharing extends Model
{
    use HasFactory;

    protected $table = 'revenue_sharing'; // Specify table name explicitly

    protected $fillable = [
        'booking_id',
        'owner_share',
        'admin_share',
        'owner_percentage',
        'admin_percentage',
        'settled_at'
    ];

    protected $casts = [
        'owner_share' => 'decimal:2',
        'admin_share' => 'decimal:2',
        'owner_percentage' => 'decimal:2',
        'admin_percentage' => 'decimal:2',
        'settled_at' => 'datetime'
    ];

    // Relationships
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
