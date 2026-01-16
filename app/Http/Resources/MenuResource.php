<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'restaurant_id' => $this->restaurant_id,
            'item_name' => $this->name,
            'name' => $this->name,
            'description' => $this->description,
            'image_url' => $this->image_url,
            'price' => $this->price,
            'customization_options' => $this->customization_options,
            'availability_status' => $this->availability_status
                ?? ($this->is_available ? 'available' : 'unavailable'),
            'is_available' => $this->is_available,
        ];
    }
}
