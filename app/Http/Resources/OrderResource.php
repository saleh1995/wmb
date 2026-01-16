<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'order_status' => $this->status,
            'total_amount' => $this->total_amount,
            'address' => $this->address,
            'created_at' => $this->created_at,
            'restaurant' => $this->whenLoaded('restaurant', function () {
                return new RestaurantResource($this->restaurant);
            }),
            'items' => $this->whenLoaded('items', function () {
                return $this->items->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'menu_id' => $item->menu_id,
                        'menu_name' => $item->menu?->name,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'price' => $item->unit_price,
                        'customization_selected' => $item->customization_selected,
                    ];
                });
            }),
            'payment' => $this->whenLoaded('payment', function () {
                return [
                    'payment_method' => $this->payment->payment_method,
                    'payment_status' => $this->payment->payment_status,
                    'transaction_id' => $this->payment->transaction_id,
                    'amount' => $this->payment->amount,
                    'paid_at' => $this->payment->paid_at,
                ];
            }),
            'delivery' => $this->whenLoaded('delivery', function () {
                return [
                    'delivery_status' => $this->delivery->delivery_status,
                    'eta_minutes' => $this->delivery->eta_minutes,
                    'estimated_time' => $this->delivery->estimated_time,
                    'actual_time' => $this->delivery->actual_time,
                    'driver' => $this->delivery->driver ? [
                        'id' => $this->delivery->driver->id,
                        'name' => $this->delivery->driver->name,
                        'phone' => $this->delivery->driver->phone,
                    ] : null,
                    'driver_lat' => $this->delivery->driver_lat,
                    'driver_lng' => $this->delivery->driver_lng,
                ];
            }),
            'review' => $this->whenLoaded('review', function () {
                return $this->review ? new ReviewResource($this->review) : null;
            }),
        ];
    }
}
