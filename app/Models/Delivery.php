<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Delivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'driver_id',
        'delivery_status',
        'eta_minutes',
        'estimated_time',
        'actual_time',
        'driver_lat',
        'driver_lng',
    ];

    protected $casts = [
        'eta_minutes' => 'integer',
        'estimated_time' => 'datetime',
        'actual_time' => 'datetime',
        'driver_lat' => 'decimal:7',
        'driver_lng' => 'decimal:7',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }
}
