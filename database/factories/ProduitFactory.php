<?php

namespace Database\Factories;

use App\Models\Categorie;
use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProduitFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => fake()->unique()->words(2, true),
            'reference' => 'REF-' . fake()->unique()->numerify('#####'),
            'code_barre' => fake()->optional()->ean13(),
            'description' => fake()->optional()->sentence(),
            'prix_achat' => fake()->numberBetween(100, 10000),
            'prix_vente' => fake()->numberBetween(1500, 20000),
            'tax_group' => fake()->randomElement(['A', 'B', 'C', 'D']),
            'quantite_stock' => fake()->numberBetween(0, 100),
            'stock_minimum' => fake()->numberBetween(5, 20),
            'unite' => fake()->randomElement(['pièce', 'kg', 'litre', 'mètre', 'boîte']),
            'categorie_id' => Categorie::factory(),
            'actif' => true,
        ];
    }
}
