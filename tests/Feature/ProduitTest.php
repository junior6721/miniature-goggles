<?php

use App\Models\Categorie;
use App\Models\Produit;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->categorie = Categorie::factory()->create();
});

test('un utilisateur non authentifié ne peut pas accéder aux produits', function () {
    $response = $this->get(route('produits.index'));
    $response->assertRedirect(route('login'));
});

test('un utilisateur authentifié peut voir la liste des produits', function () {
    $response = $this->actingAs($this->user)->get(route('produits.index'));
    $response->assertStatus(200);
    $response->assertViewIs('produits.index');
});

test('un produit peut être créé avec des données valides', function () {
    $data = [
        'nom' => 'Produit Test',
        'reference' => 'REF-001',
        'code_barre' => '123456789',
        'prix_achat' => 1000,
        'prix_vente' => 1500,
        'tax_group' => 'B',
        'quantite_stock' => 50,
        'stock_minimum' => 10,
        'unite' => 'pièce',
        'categorie_id' => $this->categorie->id,
    ];

    $response = $this->actingAs($this->user)->post(route('produits.store'), $data);

    $response->assertRedirect(route('produits.index'));
    $this->assertDatabaseHas('produits', ['nom' => 'Produit Test', 'reference' => 'REF-001']);
});

test('la création échoue sans nom', function () {
    $data = [
        'reference' => 'REF-002',
        'prix_achat' => 1000,
        'prix_vente' => 1500,
        'tax_group' => 'B',
        'quantite_stock' => 50,
        'stock_minimum' => 10,
        'unite' => 'pièce',
        'categorie_id' => $this->categorie->id,
    ];

    $response = $this->actingAs($this->user)->post(route('produits.store'), $data);

    $response->assertSessionHasErrors('nom');
    $this->assertDatabaseMissing('produits', ['reference' => 'REF-002']);
});

test('la création échoue avec une référence dupliquée', function () {
    Produit::factory()->create(['reference' => 'REF-DUP']);

    $data = [
        'nom' => 'Produit Dupliqué',
        'reference' => 'REF-DUP',
        'prix_achat' => 1000,
        'prix_vente' => 1500,
        'tax_group' => 'B',
        'quantite_stock' => 50,
        'stock_minimum' => 10,
        'unite' => 'pièce',
        'categorie_id' => $this->categorie->id,
    ];

    $response = $this->actingAs($this->user)->post(route('produits.store'), $data);

    $response->assertSessionHasErrors('reference');
});

test('la création échoue avec un prix négatif', function () {
    $data = [
        'nom' => 'Produit Négatif',
        'reference' => 'REF-NEG',
        'prix_achat' => -100,
        'prix_vente' => 1500,
        'tax_group' => 'B',
        'quantite_stock' => 50,
        'stock_minimum' => 10,
        'unite' => 'pièce',
        'categorie_id' => $this->categorie->id,
    ];

    $response = $this->actingAs($this->user)->post(route('produits.store'), $data);

    $response->assertSessionHasErrors('prix_achat');
});

test('la création échoue avec un groupe de taxe invalide', function () {
    $data = [
        'nom' => 'Produit Taxe',
        'reference' => 'REF-TAX',
        'prix_achat' => 1000,
        'prix_vente' => 1500,
        'tax_group' => 'X',
        'quantite_stock' => 50,
        'stock_minimum' => 10,
        'unite' => 'pièce',
        'categorie_id' => $this->categorie->id,
    ];

    $response = $this->actingAs($this->user)->post(route('produits.store'), $data);

    $response->assertSessionHasErrors('tax_group');
});

test('un produit peut être mis à jour', function () {
    $produit = Produit::factory()->create(['categorie_id' => $this->categorie->id]);

    $data = [
        'nom' => 'Produit Modifié',
        'reference' => $produit->reference,
        'prix_achat' => 2000,
        'prix_vente' => 3000,
        'tax_group' => 'A',
        'stock_minimum' => 5,
        'unite' => 'kg',
        'categorie_id' => $this->categorie->id,
    ];

    $response = $this->actingAs($this->user)->put(route('produits.update', $produit), $data);

    $response->assertRedirect(route('produits.index'));
    $this->assertDatabaseHas('produits', ['nom' => 'Produit Modifié']);
});

test('un produit peut être désactivé', function () {
    $produit = Produit::factory()->create(['categorie_id' => $this->categorie->id]);

    $response = $this->actingAs($this->user)->delete(route('produits.destroy', $produit));

    $response->assertRedirect(route('produits.index'));
    $this->assertDatabaseHas('produits', ['id' => $produit->id, 'actif' => false]);
});
