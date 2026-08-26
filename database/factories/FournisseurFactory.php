<?php

namespace Database\Factories;

use App\Models\Fournisseur;
use Illuminate\Database\Eloquent\Factories\Factory;

class FournisseurFactory extends Factory
{
    public function definition(): array
    {
        return [
            'societe' => fake()->unique()->company(),
            'contact' => fake()->name(),
            'telephone' => fake()->optional()->phoneNumber(),
            'email' => fake()->optional()->safeEmail(),
            'adresse' => fake()->optional()->address(),
            'actif' => true,
        ];
    }
}
