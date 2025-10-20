<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TimeSlotResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'time' => $this['time'],
            'formatted_time' => $this['formatted_time'],
            'duration_minutes' => $this['duration_minutes'],
            'is_general_availability' => $this['is_general_availability'],
        ];
    }
}
