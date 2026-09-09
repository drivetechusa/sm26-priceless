<?php

use App\Models\ApiClient;
use App\Models\PickupLocation;
use Laravel\Sanctum\Sanctum;

test('lists active pickup locations', function () {
    Sanctum::actingAs(ApiClient::factory()->create(), ['read']);

    $active = PickupLocation::factory()->create(['active' => true]);
    PickupLocation::factory()->create(['active' => false]);

    $response = $this->getJson('/api/v1/pickup-locations');

    $response->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $active->id);
});
