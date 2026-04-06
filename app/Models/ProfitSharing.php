<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class ProfitSharing extends Model
{
    protected $fillable = [
        'owner_id',
        'motor_id',
        'booking_id',
        'total_rental_amount',
        'admin_fee',
        'owner_share',
        'status',
        'paid_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'total_rental_amount' => 'decimal:2',
            'admin_fee' => 'decimal:2',
            'owner_share' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function motor(): BelongsTo
    {
        return $this->belongsTo(Motor::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
