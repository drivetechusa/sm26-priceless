<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EnrollmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $seminar = $this->relationLoaded('seminars') ? $this->seminars->first() : null;

        return [
            'id' => $this->id,
            'confirmation_number' => $this->username,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            'status' => $this->status?->value,
            'type' => $this->type?->value,
            'seminar' => $seminar ? [
                'id' => $seminar->id,
                'date' => $seminar->date?->toIso8601String(),
                'classroom' => $seminar->classroom?->name,
            ] : null,
        ];
    }
}
