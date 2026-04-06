<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'booking_code',
        'customer_name',
        'customer_phone',
        'customer_id_number',
        'motor_id',
        'rental_rate_id',
        'start_at',
        'end_at',
        'duration_days',
        'total_amount',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'total_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function motor(): BelongsTo
    {
        return $this->belongsTo(Motor::class);
    }

    public function rentalRate(): BelongsTo
    {
        return $this->belongsTo(RentalRate::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function profitSharing(): BelongsTo
    {
        return $this->belongsTo(ProfitSharing::class);
    }
}
