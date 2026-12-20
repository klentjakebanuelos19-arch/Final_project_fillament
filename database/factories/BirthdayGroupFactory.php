<?php

namespace Database\Factories;

use App\Models\BirthdayGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BirthdayGroup>
 */
class BirthdayGroupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word(),
        ];
    }
}
