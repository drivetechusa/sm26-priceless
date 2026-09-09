<?php

use App\Models\ApiClient;
use App\Models\Seminar;
use Laravel\Sanctum\Sanctum;

test('lists open upcoming seminars only', function () {
    Sanctum::actingAs(ApiClient::factory()->create(), ['read']);

    $open = Seminar::factory()->create(['date' => now()->addWeek(), 'full' => false, 'cancelled' => false]);
    Seminar::factory()->create(['date' => now()->addWeek(), 'full' => true]);
    Seminar::factory()->create(['date' => now()->addWeek(), 'cancelled' => true]);
    Seminar::factory()->create(['date' => now()->subWeek()]);

    $response = $this->getJson('/api/v1/seminars');

    $response->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $open->id);
});

test('filters by classroom', function () {
    Sanctum::actingAs(ApiClient::factory()->create(), ['read']);

    $matching = Seminar::factory()->create(['date' => now()->addWeek()]);
    Seminar::factory()->create(['date' => now()->addWeek()]);

    $response = $this->getJson('/api/v1/seminars?classroom_id='.$matching->classroom_id);

    $response->assertOk()->assertJsonCount(1, 'data');
});

test('requires authentication', function () {
    $this->getJson('/api/v1/seminars')->assertUnauthorized();
});
