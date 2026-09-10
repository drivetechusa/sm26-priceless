<?php

use App\Models\ApiClient;
use App\Models\Classroom;
use Laravel\Sanctum\Sanctum;

test('lists active classrooms with pricing', function () {
    Sanctum::actingAs(ApiClient::factory()->create(), ['read']);

    $active = Classroom::factory()->create(['name' => 'Main Campus', 'active' => true, 'teen_price' => 350]);
    Classroom::factory()->create(['active' => false]);

    $response = $this->getJson('/api/v1/classrooms');

    $response->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $active->id)
        ->assertJsonPath('data.0.name', 'Main Campus');

    expect((float) $response->json('data.0.pricing.teen_price'))->toBe(350.0);
});

test('requires authentication', function () {
    $this->getJson('/api/v1/classrooms')->assertUnauthorized();
});
