<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrackingResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $delivery = $this->delivery;
        $driver = $delivery?->driver;

        return [
            'order_id' => $this->id,
            'order_status' => $this->status,
            'delivery_status' => $delivery?->delivery_status,
            'eta_minutes' => $delivery?->eta_minutes,
            'estimated_time' => $delivery?->estimated_time,
            'driver_name' => $driver?->name,
            'driver_phone' => $driver?->phone,
            'driver_lat' => $delivery?->driver_lat,
            'driver_lng' => $delivery?->driver_lng,
        ];
    }
}
