<?php

use App\Models\Categorie;
use App\Models\Client;
use App\Models\Commande;
use App\Models\CommandeLigne;
use App\Models\Produit;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->categorie = Categorie::factory()->create();
    $this->produit = Produit::factory()->create([
        'categorie_id' => $this->categorie->id,
        'quantite_stock' => 100,
        'prix_vente' => 5000,
    ]);
    $this->client = Client::factory()->create();
});

test('un utilisateur non authentifié ne peut pas accéder aux commandes', function () {
    $response = $this->get(route('commandes.index'));
    $response->assertRedirect(route('login'));
});

test('un utilisateur authentifié peut voir la liste des commandes', function () {
    $response = $this->actingAs($this->user)->get(route('commandes.index'));
    $response->assertStatus(200);
});

test('une commande client peut être créée', function () {
    $data = [
        'type' => 'client',
        'client_id' => $this->client->id,
        'date_commande' => now()->toDateString(),
        'notes' => 'Commande test',
        'produits' => [
            ['id' => $this->produit->id, 'quantite' => 5, 'prix' => 5000],
        ],
    ];

    $response = $this->actingAs($this->user)->post(route('commandes.store'), $data);

    $response->assertRedirect();
    $this->assertDatabaseHas('commandes', ['type' => 'client', 'client_id' => $this->client->id]);
    $this->assertDatabaseHas('commande_lignes', ['produit_id' => $this->produit->id, 'quantite' => 5]);
});

test('la création échoue sans produits', function () {
    $data = [
        'type' => 'client',
        'client_id' => $this->client->id,
        'produits' => [],
    ];

    $response = $this->actingAs($this->user)->post(route('commandes.store'), $data);

    $response->assertSessionHasErrors('produits');
});

test('la création échoue avec type invalide', function () {
    $data = [
        'type' => 'invalide',
        'client_id' => $this->client->id,
        'produits' => [
            ['id' => $this->produit->id, 'quantite' => 1, 'prix' => 5000],
        ],
    ];

    $response = $this->actingAs($this->user)->post(route('commandes.store'), $data);

    $response->assertSessionHasErrors('type');
});

test('la création échoue avec un client inexistant', function () {
    $data = [
        'type' => 'client',
        'client_id' => 99999,
        'produits' => [
            ['id' => $this->produit->id, 'quantite' => 1, 'prix' => 5000],
        ],
    ];

    $response = $this->actingAs($this->user)->post(route('commandes.store'), $data);

    $response->assertSessionHasErrors('client_id');
});

test('le statut peut être mis à jour', function () {
    $commande = Commande::factory()->create([
        'type' => 'client',
        'client_id' => $this->client->id,
        'statut' => 'en_attente',
        'user_id' => $this->user->id,
    ]);

    $response = $this->actingAs($this->user)->patch(route('commandes.statut', $commande), [
        'statut' => 'confirmee',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('commandes', ['id' => $commande->id, 'statut' => 'confirmee']);
});

test('la mise à jour du statut échoue avec statut invalide', function () {
    $commande = Commande::factory()->create([
        'type' => 'client',
        'client_id' => $this->client->id,
        'statut' => 'en_attente',
        'user_id' => $this->user->id,
    ]);

    $response = $this->actingAs($this->user)->patch(route('commandes.statut', $commande), [
        'statut' => 'invalide',
    ]);

    $response->assertSessionHasErrors('statut');
});

test('une commande peut être supprimée', function () {
    $commande = Commande::factory()->create([
        'type' => 'client',
        'client_id' => $this->client->id,
        'user_id' => $this->user->id,
    ]);

    $response = $this->actingAs($this->user)->delete(route('commandes.destroy', $commande));

    $response->assertRedirect(route('commandes.index'));
    $this->assertDatabaseMissing('commandes', ['id' => $commande->id]);
});
