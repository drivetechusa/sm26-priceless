<?php

use App\Models\ApiClient;
use App\Models\Zipcode;
use Laravel\Sanctum\Sanctum;

test('shows city and state for a zipcode', function () {
    Sanctum::actingAs(ApiClient::factory()->create(), ['read']);

    $zipcode = Zipcode::factory()->create(['zipcode' => 29445, 'city' => 'Summerville', 'state' => 'SC']);

    $response = $this->getJson('/api/v1/zipcodes/'.$zipcode->zipcode);

    $response->assertOk()->assertJson(['data' => [
        'zipcode' => 29445,
        'city' => 'Summerville',
        'state' => 'SC',
    ]]);
});

test('404s for an unknown zipcode', function () {
    Sanctum::actingAs(ApiClient::factory()->create(), ['read']);

    $this->getJson('/api/v1/zipcodes/00000')->assertNotFound();
});
