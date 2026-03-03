<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StateResource extends JsonResource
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
            'zone_id' => (int) $this->zone_id,
            'zone_txt' => (string) $this->zone?->title ?? "",
            'state_id' => (int) $this->state_id,
            'title' => (string) $this->title,
            'created_at' => (string) formatDateTime($this->created_at),
        ];
    }
}
