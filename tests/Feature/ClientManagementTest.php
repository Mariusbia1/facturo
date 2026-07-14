<?php

use App\Models\Client;
use App\Models\User;

test('an authenticated user can create and update a client', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('clients.store'), [
        'name' => 'Nova Studio',
        'contact_name' => 'Nadia Sossa',
        'email' => 'contact@nova.test',
        'phone' => '+229 01 00 00 00 00',
        'tax_number' => '3202412345678',
        'address' => 'Haie Vive',
        'city' => 'Cotonou',
        'country' => 'Bénin',
    ]);

    $client = Client::query()->firstOrFail();
    $response->assertRedirectToRoute('clients.edit', $client);
    expect($client->user_id)->toBe($user->id)
        ->and($client->name)->toBe('Nova Studio');

    $this->put(route('clients.update', $client), [
        'name' => 'Nova Creative Studio',
        'contact_name' => $client->contact_name,
        'email' => $client->email,
        'phone' => $client->phone,
        'tax_number' => $client->tax_number,
        'address' => $client->address,
        'city' => $client->city,
        'country' => $client->country,
    ])->assertRedirectToRoute('clients.index');

    expect($client->fresh()->name)->toBe('Nova Creative Studio');
});

test('a user cannot edit another users client', function () {
    $user = User::factory()->create();
    $client = Client::factory()->create();

    $this->actingAs($user)
        ->get(route('clients.edit', $client))
        ->assertForbidden();
});
