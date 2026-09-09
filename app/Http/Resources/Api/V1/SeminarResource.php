<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SeminarResource extends JsonResource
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
            'date' => $this->date?->toIso8601String(),
            'class_type' => $this->class_type,
            'sale_price' => $this->sale_price,
            'classroom' => [
                'id' => $this->classroom?->id,
                'name' => $this->classroom?->name,
            ],
        ];
    }
}
