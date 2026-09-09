<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClassroomResource extends JsonResource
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
            'name' => $this->name,
            'address' => $this->address,
            'phone' => $this->phone,
            'pricing' => [
                'teen_price' => $this->teen_price,
                'ext_price' => $this->ext_price,
                'adv_price' => $this->adv_price,
                'lxl_price' => $this->lxl_price,
                'lxl_discount_price' => $this->lxl_discount_price,
                'point_price' => $this->point_price,
                'permit_test_price' => $this->permit_test_price,
                'road_test_price' => $this->road_test_price,
                'evaluation_price' => $this->evaluation_price,
                'instructor_course_price' => $this->instructor_course_price,
                'hand_controls_price' => $this->hand_controls_price,
                'insurance_price' => $this->insurance_price,
            ],
        ];
    }
}
