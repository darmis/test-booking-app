<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'date' => $this->date,
            'time' => $this->time,
            'status' => $this->status,
            'client_email' => $this->client_email,
            'client_name' => $this->client_name,
            'notes' => $this->notes,
            'confirmation_token' => $this->when($request->user()?->isAdmin(), $this->confirmation_token),
            'confirmation_sent_at' => $this->confirmation_sent_at,
            'confirmation_expires_at' => $this->confirmation_expires_at,
            'confirmed_at' => $this->confirmed_at,
            'confirmation_ip' => $this->confirmation_ip,
            'confirmation_notes' => $this->confirmation_notes,
            'is_expired' => $this->confirmation_expires_at && \Carbon\Carbon::parse($this->confirmation_expires_at)->isPast(),
            'service' => new ServiceResource($this->whenLoaded('service')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
