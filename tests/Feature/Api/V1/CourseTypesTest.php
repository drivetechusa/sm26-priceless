<?php

use App\Models\ApiClient;
use Laravel\Sanctum\Sanctum;

test('lists the public course types', function () {
    Sanctum::actingAs(ApiClient::factory()->create(), ['read']);

    $response = $this->getJson('/api/v1/course-types');

    $response->assertOk()
        ->assertJsonFragment(['value' => 'Beginner Basic'])
        ->assertJsonFragment(['value' => 'Teen'])
        ->assertJsonFragment(['value' => 'BTW Only'])
        ->assertJsonFragment(['value' => 'Point Reduction'])
        ->assertJsonMissing(['value' => 'Instructor Course']);
});

test('requires authentication', function () {
    $this->getJson('/api/v1/course-types')->assertUnauthorized();
});

test('requires the read ability', function () {
    Sanctum::actingAs(ApiClient::factory()->create(), ['enroll']);

    $this->getJson('/api/v1/course-types')->assertForbidden();
});
