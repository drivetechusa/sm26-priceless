<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\StudentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\EnrollStudentRequest;
use App\Http\Resources\Api\V1\EnrollmentResource;
use App\Models\School;
use App\Models\Scopes\ExcludesSandboxScope;
use App\Models\Scopes\ExcludesSandboxSeminarsScope;
use App\Models\Seminar;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EnrollmentController extends Controller
{
    public function store(EnrollStudentRequest $request): JsonResponse
    {
        $isSandbox = $request->user()->sandbox;

        $student = DB::transaction(function () use ($request, $isSandbox) {
            $student = Student::create($request->safe()->except('seminar_id') + [
                'school_id' => $isSandbox ? School::sandboxId() : config('app.default_school_id'),
                'status' => StudentStatus::INQUIRED,
            ]);

            $student->username = config('app.username_prefix').$student->id;
            $student->save();

            if ($seminarId = $request->validated('seminar_id')) {
                $seminarQuery = Seminar::whereKey($seminarId)->lockForUpdate();

                if ($isSandbox) {
                    $seminarQuery->withoutGlobalScope(ExcludesSandboxSeminarsScope::class)
                        ->whereHas('classroom', fn ($q) => $q->withoutGlobalScope(ExcludesSandboxScope::class)->where('school_id', School::sandboxId()));
                }

                $seminar = $seminarQuery->firstOrFail();

                if ($seminar->cancelled || $seminar->full) {
                    throw ValidationException::withMessages([
                        'seminar_id' => 'This class is no longer available for enrollment.',
                    ]);
                }

                $student->seminars()->attach($seminar->id, [
                    'level' => $student->type->label(),
                    'tuition' => $seminar->sale_price,
                ]);
            }

            return $student;
        });

        $student->load(['seminars' => function ($query) use ($isSandbox) {
            if ($isSandbox) {
                $query->withoutGlobalScope(ExcludesSandboxSeminarsScope::class);
            }

            $query->with(['classroom' => function ($classroomQuery) use ($isSandbox) {
                if ($isSandbox) {
                    $classroomQuery->withoutGlobalScope(ExcludesSandboxScope::class);
                }
            }]);
        }]);

        return (new EnrollmentResource($student))->response()->setStatusCode(201);
    }
}
