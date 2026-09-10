<?php

use App\Models\ApiClient;
use App\Models\Classroom;
use App\Models\School;
use App\Models\Scopes\ExcludesSandboxScope;
use App\Models\Scopes\ExcludesSandboxSeminarsScope;
use App\Models\Seminar;
use App\Models\Student;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    $this->artisan('sandbox:setup')->assertSuccessful();
    $this->realSchoolId = School::factory()->create()->id;
});

test('a sandbox token only sees sandbox classrooms', function () {
    Classroom::factory()->create(['name' => 'Real Classroom', 'school_id' => $this->realSchoolId, 'active' => true]);

    Sanctum::actingAs(ApiClient::factory()->sandbox()->create(), ['read']);
    $response = $this->getJson('/api/v1/classrooms');

    $response->assertOk();
    expect(collect($response->json('data'))->pluck('name'))
        ->toContain('Sandbox Classroom')
        ->not->toContain('Real Classroom');
});

test('a real token never sees the sandbox classroom', function () {
    Classroom::factory()->create(['name' => 'Real Classroom', 'school_id' => $this->realSchoolId, 'active' => true]);

    Sanctum::actingAs(ApiClient::factory()->create(), ['read']);
    $response = $this->getJson('/api/v1/classrooms');

    $response->assertOk();
    expect(collect($response->json('data'))->pluck('name'))
        ->toContain('Real Classroom')
        ->not->toContain('Sandbox Classroom');
});

test('a sandbox token only sees sandbox seminars', function () {
    $realClassroom = Classroom::factory()->create(['school_id' => $this->realSchoolId, 'active' => true]);
    Seminar::factory()->create(['classroom_id' => $realClassroom->id, 'date' => now()->addWeek()]);

    Sanctum::actingAs(ApiClient::factory()->sandbox()->create(), ['read']);
    $response = $this->getJson('/api/v1/seminars');

    $response->assertOk();
    $classroomNames = collect($response->json('data'))->pluck('classroom.name');
    expect($classroomNames->unique()->all())->toBe(['Sandbox Classroom']);
});

test('a real token never sees sandbox seminars', function () {
    $realClassroom = Classroom::factory()->create(['school_id' => $this->realSchoolId, 'active' => true]);
    Seminar::factory()->create(['classroom_id' => $realClassroom->id, 'date' => now()->addWeek()]);

    Sanctum::actingAs(ApiClient::factory()->create(), ['read']);
    $response = $this->getJson('/api/v1/seminars');

    $response->assertOk();
    expect(collect($response->json('data'))->pluck('classroom.name')->unique()->all())
        ->not->toContain('Sandbox Classroom');
});

test('a sandbox enrollment is excluded from the default Student query', function () {
    Sanctum::actingAs(ApiClient::factory()->sandbox()->create(), ['enroll']);

    $this->postJson('/api/v1/enrollments', [
        'firstname' => 'Sandy',
        'lastname' => 'Boxer',
        'type' => 'Teen',
    ])->assertCreated();

    expect(Student::where('firstname', 'Sandy')->exists())->toBeFalse();
    expect(Student::withoutGlobalScope(ExcludesSandboxScope::class)->where('firstname', 'Sandy')->exists())->toBeTrue();

    $student = Student::withoutGlobalScope(ExcludesSandboxScope::class)->where('firstname', 'Sandy')->first();
    expect($student->school_id)->toBe(School::sandboxId());
});

test('a sandbox token cannot enroll into a real seminar', function () {
    $realClassroom = Classroom::factory()->create(['school_id' => $this->realSchoolId, 'active' => true]);
    $realSeminar = Seminar::factory()->create(['classroom_id' => $realClassroom->id, 'date' => now()->addWeek()]);

    Sanctum::actingAs(ApiClient::factory()->sandbox()->create(), ['enroll']);

    $this->postJson('/api/v1/enrollments', [
        'firstname' => 'Sandy',
        'lastname' => 'Boxer',
        'type' => 'Teen',
        'seminar_id' => $realSeminar->id,
    ])->assertNotFound();
});

test('a real token cannot enroll into the sandbox seminar', function () {
    $sandboxSeminar = Seminar::withoutGlobalScope(ExcludesSandboxSeminarsScope::class)
        ->whereHas('classroom', fn ($q) => $q->withoutGlobalScope(ExcludesSandboxScope::class)->where('school_id', School::sandboxId()))
        ->first();

    Sanctum::actingAs(ApiClient::factory()->create(), ['enroll']);

    $this->postJson('/api/v1/enrollments', [
        'firstname' => 'Realer',
        'lastname' => 'Person',
        'type' => 'Teen',
        'seminar_id' => $sandboxSeminar->id,
    ])->assertNotFound();
});
