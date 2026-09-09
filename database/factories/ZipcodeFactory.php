<?php

namespace Database\Factories;

use App\Models\Zipcode;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Zipcode>
 */
class ZipcodeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'zipcode' => fake()->unique()->numberBetween(10000, 99999),
            'city' => fake()->city(),
            'state' => fake()->stateAbbr(),
        ];
    }
}
