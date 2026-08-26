<?php

use App\Models\Client;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('un utilisateur non authentifié ne peut pas accéder aux clients', function () {
    $response = $this->get(route('clients.index'));
    $response->assertRedirect(route('login'));
});

test('un utilisateur authentifié peut voir la liste des clients', function () {
    $response = $this->actingAs($this->user)->get(route('clients.index'));
    $response->assertStatus(200);
    $response->assertViewIs('clients.index');
});

test('un client peut être créé avec des données valides', function () {
    $data = [
        'societe' => 'SARL Exemple',
        'ifu' => '123456789',
        'contact' => 'Jean Dupont',
        'telephone' => '+237 690000000',
        'email' => 'contact@sarl-exemple.com',
        'adresse' => '123 Rue Principale',
    ];

    $response = $this->actingAs($this->user)->post(route('clients.store'), $data);

    $response->assertRedirect(route('clients.index'));
    $this->assertDatabaseHas('clients', ['societe' => 'SARL Exemple', 'ifu' => '123456789']);
});

test('un client peut être créé avec contact seul (sans société)', function () {
    $data = [
        'contact' => 'Marie Martin',
        'telephone' => '+237 691111111',
        'email' => 'marie@email.com',
    ];

    $response = $this->actingAs($this->user)->post(route('clients.store'), $data);

    $response->assertRedirect(route('clients.index'));
    $this->assertDatabaseHas('clients', ['contact' => 'Marie Martin']);
});

test('la création échoue sans contact ni société', function () {
    $data = [
        'telephone' => '+237 690000000',
        'email' => 'test@email.com',
    ];

    $response = $this->actingAs($this->user)->post(route('clients.store'), $data);

    $response->assertSessionHasErrors('contact');
});

test('la création échoue avec un email invalide', function () {
    $data = [
        'societe' => 'Test SARL',
        'email' => 'email-invalide',
    ];

    $response = $this->actingAs($this->user)->post(route('clients.store'), $data);

    $response->assertSessionHasErrors('email');
});

test('un client peut être mis à jour', function () {
    $client = Client::factory()->create();

    $data = [
        'societe' => 'SARL Modifiée',
        'ifu' => '987654321',
        'contact' => 'Nouveau Contact',
        'telephone' => '+237 692222222',
        'email' => 'nouveau@sarl.com',
        'adresse' => '456 Nouvelle Rue',
    ];

    $response = $this->actingAs($this->user)->put(route('clients.update', $client), $data);

    $response->assertRedirect(route('clients.index'));
    $this->assertDatabaseHas('clients', ['societe' => 'SARL Modifiée']);
});

test('un client peut être supprimé', function () {
    $client = Client::factory()->create();

    $response = $this->actingAs($this->user)->delete(route('clients.destroy', $client));

    $response->assertRedirect(route('clients.index'));
    $this->assertDatabaseMissing('clients', ['id' => $client->id]);
});
