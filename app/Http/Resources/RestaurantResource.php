<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RestaurantResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'image_url' => $this->image_url,
            'rating' => $this->rating,
            'address' => $this->address ?? $this->location,
            'phone' => $this->phone,
            'cuisine_type' => $this->cuisine_type,
        ];
    }
}
