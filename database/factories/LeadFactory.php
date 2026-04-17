<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class LeadFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'   => fake()->name(),
            'email'  => fake()->unique()->safeEmail(),
            'phone'  => fake()->phoneNumber(),
            'status' => fake()->randomElement([
                'new','contacted','qualified','lost'
            ]),
            'assigned_to' => 1, // default user (admin)
        ];
    }
}