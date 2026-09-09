<?php

namespace Database\Factories;

use App\Models\Classroom;
use App\Models\Employee;
use App\Models\Seminar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Seminar>
 */
class SeminarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'classroom_id' => Classroom::factory(),
            'employee_id' => fn () => Employee::query()->create([
                'firstname' => fake()->firstName(),
                'lastname' => fake()->lastName(),
                'active' => true,
            ])->id,
            'date' => fake()->dateTimeBetween('+1 week', '+2 months'),
            'full' => false,
            'class_type' => 'Beginner',
            'cancelled' => false,
            'sale_price' => 350,
        ];
    }
}
