<?php

namespace Database\Factories;

use App\Models\Mouvement;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MouvementFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(['entree', 'sortie']);
        $quantite = fake()->numberBetween(1, 50);
        $stockAvant = fake()->numberBetween(10, 100);

        return [
            'produit_id' => Produit::factory(),
            'user_id' => User::factory(),
            'type' => $type,
            'quantite' => $quantite,
            'stock_avant' => $stockAvant,
            'stock_apres' => $type === 'entree' ? $stockAvant + $quantite : $stockAvant - $quantite,
            'motif' => fake()->optional()->sentence(),
            'reference_doc' => fake()->optional()->bothify('DOC-####'),
        ];
    }
}
