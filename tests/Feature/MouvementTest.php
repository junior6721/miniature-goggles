<?php

use App\Models\Categorie;
use App\Models\Mouvement;
use App\Models\Produit;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->categorie = Categorie::factory()->create();
    $this->produit = Produit::factory()->create([
        'categorie_id' => $this->categorie->id,
        'quantite_stock' => 50,
    ]);
});

test('un utilisateur non authentifié ne peut pas accéder aux mouvements', function () {
    $response = $this->get(route('mouvements.index'));
    $response->assertRedirect(route('login'));
});

test('un utilisateur authentifié peut voir la liste des mouvements', function () {
    $response = $this->actingAs($this->user)->get(route('mouvements.index'));
    $response->assertStatus(200);
});

test('une entrée de stock augmente le stock', function () {
    $data = [
        'produit_id' => $this->produit->id,
        'type' => 'entree',
        'quantite' => 20,
        'motif' => 'Réception fournisseur',
    ];

    $response = $this->actingAs($this->user)->post(route('mouvements.store'), $data);

    $response->assertRedirect(route('mouvements.index'));
    $this->assertDatabaseHas('mouvements', [
        'produit_id' => $this->produit->id,
        'type' => 'entree',
        'quantite' => 20,
    ]);
    $this->assertDatabaseHas('produits', [
        'id' => $this->produit->id,
        'quantite_stock' => 70, // 50 + 20
    ]);
});

test('une sortie de stock diminue le stock', function () {
    $data = [
        'produit_id' => $this->produit->id,
        'type' => 'sortie',
        'quantite' => 10,
        'motif' => 'Vente client',
    ];

    $response = $this->actingAs($this->user)->post(route('mouvements.store'), $data);

    $response->assertRedirect(route('mouvements.index'));
    $this->assertDatabaseHas('mouvements', [
        'produit_id' => $this->produit->id,
        'type' => 'sortie',
        'quantite' => 10,
    ]);
    $this->assertDatabaseHas('produits', [
        'id' => $this->produit->id,
        'quantite_stock' => 40, // 50 - 10
    ]);
});

test('une sortie échoue si stock insuffisant', function () {
    $data = [
        'produit_id' => $this->produit->id,
        'type' => 'sortie',
        'quantite' => 100,
        'motif' => 'Trop demandé',
    ];

    $response = $this->actingAs($this->user)->post(route('mouvements.store'), $data);

    $response->assertStatus(302);
    $this->assertDatabaseMissing('mouvements', [
        'produit_id' => $this->produit->id,
        'type' => 'sortie',
        'quantite' => 100,
    ]);
    // Stock inchangé
    $this->assertDatabaseHas('produits', [
        'id' => $this->produit->id,
        'quantite_stock' => 50,
    ]);
});

test('la création échoue sans produit', function () {
    $data = [
        'type' => 'entree',
        'quantite' => 10,
    ];

    $response = $this->actingAs($this->user)->post(route('mouvements.store'), $data);

    $response->assertSessionHasErrors('produit_id');
});

test('la création échoue avec un type invalide', function () {
    $data = [
        'produit_id' => $this->produit->id,
        'type' => 'invalide',
        'quantite' => 10,
    ];

    $response = $this->actingAs($this->user)->post(route('mouvements.store'), $data);

    $response->assertSessionHasErrors('type');
});

test('la création échoue avec quantité nulle', function () {
    $data = [
        'produit_id' => $this->produit->id,
        'type' => 'entree',
        'quantite' => 0,
    ];

    $response = $this->actingAs($this->user)->post(route('mouvements.store'), $data);

    $response->assertSessionHasErrors('quantite');
});

test('un mouvement peut être supprimé par admin', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $mouvement = Mouvement::factory()->create([
        'produit_id' => $this->produit->id,
        'user_id' => $this->user->id,
    ]);

    $response = $this->actingAs($admin)->delete(route('mouvements.destroy', $mouvement));

    $response->assertRedirect(route('mouvements.index'));
    $this->assertDatabaseMissing('mouvements', ['id' => $mouvement->id]);
});
