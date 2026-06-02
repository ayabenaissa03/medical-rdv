<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Cardiology',
                'Dental',
                'General Medicine',
                'Radiology',
                'Pediatrics'
            ]),
            'price' => fake()->numberBetween(100, 500),
        ];
    }
}