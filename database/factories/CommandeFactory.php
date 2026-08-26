<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Commande;
use App\Models\Fournisseur;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommandeFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(['fournisseur', 'client']);

        return [
            'numero' => $type === 'fournisseur' ? 'CMD-F-' . fake()->unique()->numerify('####') : 'CMD-C-' . fake()->unique()->numerify('####'),
            'type' => $type,
            'fournisseur_id' => $type === 'fournisseur' ? Fournisseur::factory() : null,
            'client_id' => $type === 'client' ? Client::factory() : null,
            'statut' => fake()->randomElement(['en_attente', 'confirmee', 'recue_livree', 'annulee']),
            'date_commande' => fake()->dateTimeBetween('-1 month', 'now'),
            'notes' => fake()->optional()->sentence(),
            'user_id' => User::factory(),
        ];
    }
}
