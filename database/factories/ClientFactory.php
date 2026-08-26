<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'societe' => fake()->optional()->company(),
            'ifu' => fake()->optional()->numerify('#########'),
            'contact' => fake()->name(),
            'telephone' => fake()->optional()->phoneNumber(),
            'email' => fake()->optional()->safeEmail(),
            'adresse' => fake()->optional()->address(),
            'actif' => true,
        ];
    }
}
