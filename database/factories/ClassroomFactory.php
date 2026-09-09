<?php

namespace Database\Factories;

use App\Models\Classroom;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Classroom>
 */
class ClassroomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'school_id' => config('app.default_school_id'),
            'name' => fake()->city().' Classroom',
            'street' => fake()->streetAddress(),
            'active' => true,
            'teen_price' => 350,
            'ext_price' => 400,
            'adv_price' => 450,
            'lxl_price' => 65,
            'lxl_discount_price' => 60,
            'point_price' => 125,
            'permit_test_price' => 25,
            'road_test_price' => 75,
            'evaluation_price' => 150,
            'instructor_course_price' => 500,
            'hand_controls_price' => 200,
            'insurance_price' => 40,
        ];
    }
}
