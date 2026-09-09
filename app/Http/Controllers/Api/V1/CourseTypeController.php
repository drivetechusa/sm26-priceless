<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\StudentTypes;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class CourseTypeController extends Controller
{
    public function index(): JsonResponse
    {
        $types = collect(StudentTypes::publicEnrollmentCases())->map(fn (StudentTypes $type) => [
            'value' => $type->value,
            'label' => $type->label(),
        ])->values();

        return response()->json(['data' => $types]);
    }
}
