<?php

use App\Enums\StudentStatus;
use App\Models\ApiClient;
use App\Models\Seminar;
use App\Models\Student;
use Laravel\Sanctum\Sanctum;

function validEnrollmentPayload(array $overrides = []): array
{
    return array_merge([
        'firstname' => 'Jane',
        'lastname' => 'Doe',
        'dob' => '2009-05-01',
        'email' => 'parent@example.com',
        'phone' => '8435551234',
        'type' => 'Teen',
    ], $overrides);
}

test('creates a pending student enrollment', function () {
    Sanctum::actingAs(ApiClient::factory()->create(), ['enroll']);

    $response = $this->postJson('/api/v1/enrollments', validEnrollmentPayload());

    $response->assertCreated()
        ->assertJsonPath('data.firstname', 'Jane')
        ->assertJsonPath('data.status', StudentStatus::INQUIRED->value);

    $student = Student::firstWhere('firstname', 'Jane');
    expect($student)->not->toBeNull();
    expect($student->status)->toBe(StudentStatus::INQUIRED);
    expect($student->username)->toBe(config('app.username_prefix').$student->id);
});

test('attaches the student to the chosen open seminar', function () {
    Sanctum::actingAs(ApiClient::factory()->create(), ['enroll']);

    $seminar = Seminar::factory()->create(['full' => false, 'cancelled' => false, 'sale_price' => 350]);

    $response = $this->postJson('/api/v1/enrollments', validEnrollmentPayload(['seminar_id' => $seminar->id]));

    $response->assertCreated()->assertJsonPath('data.seminar.id', $seminar->id);

    $student = Student::firstWhere('firstname', 'Jane');
    expect($student->seminars()->where('seminars.id', $seminar->id)->exists())->toBeTrue();
});

test('rejects enrollment into a full seminar', function () {
    Sanctum::actingAs(ApiClient::factory()->create(), ['enroll']);

    $seminar = Seminar::factory()->create(['full' => true]);

    $this->postJson('/api/v1/enrollments', validEnrollmentPayload(['seminar_id' => $seminar->id]))
        ->assertUnprocessable();

    expect(Student::where('firstname', 'Jane')->exists())->toBeFalse();
});

test('rejects enrollment into a cancelled seminar', function () {
    Sanctum::actingAs(ApiClient::factory()->create(), ['enroll']);

    $seminar = Seminar::factory()->create(['cancelled' => true]);

    $this->postJson('/api/v1/enrollments', validEnrollmentPayload(['seminar_id' => $seminar->id]))
        ->assertUnprocessable();
});

test('rejects a non public course type', function () {
    Sanctum::actingAs(ApiClient::factory()->create(), ['enroll']);

    $this->postJson('/api/v1/enrollments', validEnrollmentPayload(['type' => 'Instructor Course']))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('type');
});

test('requires firstname and lastname', function () {
    Sanctum::actingAs(ApiClient::factory()->create(), ['enroll']);

    $this->postJson('/api/v1/enrollments', validEnrollmentPayload(['firstname' => null]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('firstname');
});

test('requires the enroll ability', function () {
    Sanctum::actingAs(ApiClient::factory()->create(), ['read']);

    $this->postJson('/api/v1/enrollments', validEnrollmentPayload())->assertForbidden();
});

test('requires authentication', function () {
    $this->postJson('/api/v1/enrollments', validEnrollmentPayload())->assertUnauthorized();
});
