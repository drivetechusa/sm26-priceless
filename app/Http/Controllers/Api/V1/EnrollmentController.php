<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\StudentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\EnrollStudentRequest;
use App\Http\Resources\Api\V1\EnrollmentResource;
use App\Models\Seminar;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EnrollmentController extends Controller
{
    public function store(EnrollStudentRequest $request): JsonResponse
    {
        $student = DB::transaction(function () use ($request) {
            $student = Student::create($request->safe()->except('seminar_id') + [
                'school_id' => config('app.default_school_id'),
                'status' => StudentStatus::INQUIRED,
            ]);

            $student->username = config('app.username_prefix').$student->id;
            $student->save();

            if ($seminarId = $request->validated('seminar_id')) {
                $seminar = Seminar::whereKey($seminarId)->lockForUpdate()->firstOrFail();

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

        return (new EnrollmentResource($student->load('seminars.classroom')))
            ->response()
            ->setStatusCode(201);
    }
}
