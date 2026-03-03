<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) $this->id,
            'city_id' => (int) $this->city_id,
            'title' => (string) $this->title,
            'state_id' => (int) $this->state_id,
            'state_txt' => (string) $this->state_title ?? '',
        ];
    }
}
