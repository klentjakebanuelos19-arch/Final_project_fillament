<?php

namespace Database\Factories;

use App\Models\Birthday;
use App\Models\Greeting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Greeting>
 */
class GreetingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'birthday_id' => Birthday::factory(),
            'message' => 'Happy birthday! Have a wonderful day.',
        ];
    }
}
