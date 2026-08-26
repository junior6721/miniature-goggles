<?php

namespace Database\Factories;

use App\Models\Facture;
use App\Models\Paiement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaiementFactory extends Factory
{
    protected $model = Paiement::class;

    public function definition(): array
    {
        return [
            'facture_id' => Facture::factory(),
            'montant' => fake()->numberBetween(1000, 50000),
            'date_paiement' => fake()->dateTimeBetween('-1 month', 'now'),
            'mode_paiement' => fake()->randomElement(['especes', 'virement', 'cheque', 'mobile_money', 'autre']),
            'notes' => fake()->optional()->sentence(),
            'user_id' => User::factory(),
        ];
    }
}
