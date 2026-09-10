<?php

use App\Enums\StudentStatus;
use App\Models\School;
use App\Models\Scopes\ExcludesSandboxScope;
use App\Models\Student;

beforeEach(function () {
    $this->artisan('sandbox:setup')->assertSuccessful();
    $this->realSchoolId = School::factory()->create()->id;
});

test('purges sandbox students older than the retention window', function () {
    $sandboxId = School::sandboxId();

    $old = Student::withoutGlobalScope(ExcludesSandboxScope::class)->create([
        'school_id' => $sandboxId,
        'firstname' => 'Old',
        'lastname' => 'Sandbox',
        'status' => StudentStatus::INQUIRED,
        'type' => 'Teen',
    ]);
    $old->forceFill(['created_at' => now()->subDays(10)])->save();

    $recent = Student::withoutGlobalScope(ExcludesSandboxScope::class)->create([
        'school_id' => $sandboxId,
        'firstname' => 'Recent',
        'lastname' => 'Sandbox',
        'status' => StudentStatus::INQUIRED,
        'type' => 'Teen',
    ]);

    $real = Student::create([
        'school_id' => $this->realSchoolId,
        'firstname' => 'Real',
        'lastname' => 'Student',
        'status' => StudentStatus::INQUIRED,
        'type' => 'Teen',
    ]);
    $real->forceFill(['created_at' => now()->subDays(10)])->save();

    $this->artisan('sandbox:purge')->assertSuccessful();

    expect(Student::withoutGlobalScope(ExcludesSandboxScope::class)->whereKey($old->id)->exists())->toBeFalse();
    expect(Student::withoutGlobalScope(ExcludesSandboxScope::class)->whereKey($recent->id)->exists())->toBeTrue();
    expect(Student::whereKey($real->id)->exists())->toBeTrue();
});
