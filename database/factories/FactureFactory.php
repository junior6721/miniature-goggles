<?php

namespace Database\Factories;

use App\Models\Commande;
use App\Models\Facture;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class FactureFactory extends Factory
{
    protected $model = Facture::class;

    public function definition(): array
    {
        $totalHt = fake()->numberBetween(10000, 500000);
        $tauxTva = 18;
        $montantTva = (int) ($totalHt * $tauxTva / 100);
        $totalTtc = $totalHt + $montantTva;

        return [
            'numero' => 'FACT-' . fake()->year . '-' . fake()->unique()->numerify('####'),
            'commande_id' => Commande::factory(),
            'montant_total' => $totalTtc,
            'total_ht' => $totalHt,
            'total_ttc' => $totalTtc,
            'tax_details' => [
                ['regime' => 'B', 'label' => 'B - Taxable 18%', 'base_ht' => $totalHt, 'taux' => 18, 'montant' => $montantTva],
            ],
            'statut_fiscal' => fake()->randomElement(['brouillon', 'en_attente', 'certifiee', 'rejetee', 'annulee']),
            'client_ifu' => fake()->optional()->numerify('#########'),
            'date_facture' => fake()->dateTimeBetween('-3 months', 'now'),
            'user_id' => User::factory(),
        ];
    }
}
