<?php

namespace Database\Factories;

use App\Models\Commande;
use App\Models\CommandeLigne;
use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommandeLigneFactory extends Factory
{
    public function definition(): array
    {
        return [
            'commande_id' => Commande::factory(),
            'produit_id' => Produit::factory(),
            'quantite' => fake()->numberBetween(1, 10),
            'prix_unitaire' => fake()->numberBetween(1000, 10000),
        ];
    }
}
