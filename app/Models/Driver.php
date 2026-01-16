<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'vehicle_type',
        'availability_status',
        'is_available',
        'driver_lat',
        'driver_lng',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'driver_lat' => 'decimal:7',
        'driver_lng' => 'decimal:7',
    ];

    public function deliveries(): HasMany
    {
        return $this->hasMany(Delivery::class);
    }
}
