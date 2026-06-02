<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppointmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id,
            'service_id' => Service::inRandomOrder()->first()->id,
            'appointment_date' => fake()
                ->dateTimeBetween('now', '+30 days')
                ->format('Y-m-d'),

            'appointment_time' => fake()->time(),

            'status' => fake()->randomElement([
                'pending',
                'confirmed',
                'cancelled'
            ]),
        ];
    }
}