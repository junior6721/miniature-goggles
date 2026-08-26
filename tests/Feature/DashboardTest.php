<?php

use App\Models\Categorie;
use App\Models\Client;
use App\Models\Produit;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('un utilisateur non authentifié ne peut pas accéder au dashboard', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('un utilisateur authentifié peut accéder au dashboard', function () {
    $response = $this->actingAs($this->user)->get(route('dashboard'));
    $response->assertStatus(200);
    $response->assertViewIs('dashboard.index');
});

test('le dashboard affiche les statistiques de base', function () {
    $categorie = Categorie::factory()->create();
    Produit::factory()->count(3)->create([
        'categorie_id' => $categorie->id,
        'actif' => true,
    ]);
    Produit::factory()->create([
        'categorie_id' => $categorie->id,
        'actif' => true,
        'quantite_stock' => 2,
        'stock_minimum' => 10,
    ]);

    $response = $this->actingAs($this->user)->get(route('dashboard'));

    $response->assertStatus(200);
    $response->assertViewHas('stats');
    $response->assertViewHas('alertes');
    $response->assertViewHas('graphique_mouvements');
    $response->assertViewHas('graphique_top');
    $response->assertViewHas('graphique_ca');
    $response->assertViewHas('top_clients');
    $response->assertViewHas('top_fournisseurs');
});

test('le dashboard affiche les alertes de rupture de stock', function () {
    $categorie = Categorie::factory()->create();
    $produit = Produit::factory()->create([
        'categorie_id' => $categorie->id,
        'actif' => true,
        'nom' => 'Produit en Rupture',
        'quantite_stock' => 1,
        'stock_minimum' => 10,
    ]);

    $response = $this->actingAs($this->user)->get(route('dashboard'));

    $response->assertStatus(200);
    $response->assertSee('Produit en Rupture');
});

test('les graphiques contiennent les bonnes données', function () {
    $categorie = Categorie::factory()->create();
    $produit = Produit::factory()->create(['categorie_id' => $categorie->id]);

    $response = $this->actingAs($this->user)->get(route('dashboard'));

    $response->assertViewHas('graphique_mouvements', function ($graph) {
        return isset($graph['labels']) && isset($graph['entrees']) && isset($graph['sorties']);
    });

    $response->assertViewHas('graphique_ca', function ($graph) {
        return isset($graph['labels']) && isset($graph['ca']) && isset($graph['achats']);
    });
});
