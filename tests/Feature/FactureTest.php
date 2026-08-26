<?php

use App\Models\Commande;
use App\Models\Facture;
use App\Models\Paiement;
use App\Models\Produit;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->produit = Produit::factory()->create([
        'quantite_stock' => 100,
        'prix_vente' => 5000,
    ]);
    $this->commande = Commande::factory()->create([
        'type' => 'client',
        'statut' => 'recue_livree',
        'user_id' => $this->user->id,
    ]);
});

test('un utilisateur non authentifié ne peut pas accéder aux factures', function () {
    $response = $this->get(route('factures.index'));
    $response->assertRedirect(route('login'));
});

test('un utilisateur authentifié peut voir la liste des factures', function () {
    $response = $this->actingAs($this->user)->get(route('factures.index'));
    $response->assertStatus(200);
    $response->assertViewIs('factures.index');
});

test('une facture peut être générée depuis une commande recue/livrée', function () {
    $response = $this->actingAs($this->user)->post(route('commandes.facture.generer', $this->commande));

    $response->assertRedirect();
    $this->assertDatabaseHas('factures', [
        'commande_id' => $this->commande->id,
        'statut_fiscal' => 'brouillon',
    ]);
});

test('on ne peut pas générer une facture pour une commande non livrée', function () {
    $commande = Commande::factory()->create([
        'type' => 'client',
        'statut' => 'en_attente',
        'user_id' => $this->user->id,
    ]);

    $response = $this->actingAs($this->user)->post(route('commandes.facture.generer', $commande));

    $response->assertRedirect();
    $response->assertSessionHas('error');
});

test('on ne peut pas générer deux fois la même facture', function () {
    $this->actingAs($this->user)->post(route('commandes.facture.generer', $this->commande));
    $response = $this->actingAs($this->user)->post(route('commandes.facture.generer', $this->commande));

    $response->assertRedirect();
    $response->assertSessionHas('error');
    $this->assertEquals(1, Facture::where('commande_id', $this->commande->id)->count());
});

test('une facture peut être affichée', function () {
    $facture = Facture::factory()->create([
        'commande_id' => $this->commande->id,
        'user_id' => $this->user->id,
    ]);

    $response = $this->actingAs($this->user)->get(route('factures.show', $facture));

    $response->assertStatus(200);
    $response->assertViewIs('factures.show');
});

test('un paiement peut être ajouté à une facture', function () {
    $facture = Facture::factory()->create([
        'commande_id' => $this->commande->id,
        'total_ttc' => 100000,
        'user_id' => $this->user->id,
    ]);

    $response = $this->actingAs($this->user)->post(route('factures.paiements.store', $facture), [
        'montant' => 50000,
        'date_paiement' => now()->toDateString(),
        'mode_paiement' => 'especes',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('paiements', [
        'facture_id' => $facture->id,
        'montant' => 50000,
    ]);
});

test('un paiement ne peut pas dépasser le reste à payer', function () {
    $facture = Facture::factory()->create([
        'commande_id' => $this->commande->id,
        'montant_total' => 50000,
        'total_ttc' => 50000,
        'user_id' => $this->user->id,
    ]);

    $response = $this->actingAs($this->user)->post(route('factures.paiements.store', $facture), [
        'montant' => 60000,
        'date_paiement' => now()->toDateString(),
        'mode_paiement' => 'especes',
    ]);

    $response->assertSessionHasErrors('montant');
});

test('un paiement peut être supprimé', function () {
    $facture = Facture::factory()->create([
        'commande_id' => $this->commande->id,
        'user_id' => $this->user->id,
    ]);
    $paiement = Paiement::factory()->create([
        'facture_id' => $facture->id,
        'user_id' => $this->user->id,
    ]);

    $response = $this->actingAs($this->user)->delete(route('paiements.destroy', $paiement));

    $response->assertRedirect();
    $this->assertDatabaseMissing('paiements', ['id' => $paiement->id]);
});

test('le statut paiement est calculé correctement', function () {
    $facture = Facture::factory()->create([
        'commande_id' => $this->commande->id,
        'montant_total' => 100000,
        'total_ttc' => 100000,
        'user_id' => $this->user->id,
    ]);

    expect($facture->statut_paiement)->toBe('impayee');

    Paiement::factory()->create([
        'facture_id' => $facture->id,
        'montant' => 50000,
        'user_id' => $this->user->id,
    ]);
    $facture = $facture->fresh();
    expect($facture->statut_paiement)->toBe('partiellement_payee');

    Paiement::factory()->create([
        'facture_id' => $facture->id,
        'montant' => 50000,
        'user_id' => $this->user->id,
    ]);
    $facture = $facture->fresh();
    expect($facture->statut_paiement)->toBe('payee');
});

test('le PDF peut être téléchargé', function () {
    $facture = Facture::factory()->create([
        'commande_id' => $this->commande->id,
        'user_id' => $this->user->id,
    ]);

    $response = $this->actingAs($this->user)->get(route('factures.pdf', $facture));

    $response->assertStatus(200);
    $response->assertHeader('content-type', 'application/pdf');
});

test('le filtrage par statut fonctionne', function () {
    Facture::factory()->create([
        'commande_id' => $this->commande->id,
        'total_ttc' => 100000,
        'statut_fiscal' => 'brouillon',
        'user_id' => $this->user->id,
    ]);
    Facture::factory()->create([
        'commande_id' => Commande::factory()->create(['type' => 'client', 'statut' => 'recue_livree', 'user_id' => $this->user->id]),
        'total_ttc' => 50000,
        'statut_fiscal' => 'certifiee',
        'user_id' => $this->user->id,
    ]);

    $response = $this->actingAs($this->user)->get(route('factures.index', ['statut_fiscal' => 'brouillon']));

    $response->assertStatus(200);
});
