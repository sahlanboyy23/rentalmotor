<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Motor extends Model
{
    protected $fillable = [
        'owner_id',
        'code',
        'brand',
        'model_name',
        'plate_number',
        'color',
        'year',
        'transmission',
        'engine_cc',
        'daily_rate',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'daily_rate' => 'decimal:2',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function rentalRates(): HasMany
    {
        return $this->hasMany(RentalRate::class);
    }

    public function profitSharings(): HasMany
    {
        return $this->hasMany(ProfitSharing::class);
    }
}
