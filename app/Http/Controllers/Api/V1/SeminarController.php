<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\SeminarResource;
use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SeminarController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $seminars = Seminar::query()
            ->where('cancelled', false)
            ->where('full', false)
            ->where('date', '>=', now())
            ->when($request->integer('classroom_id'), fn ($query, $classroomId) => $query->where('classroom_id', $classroomId))
            ->when($request->string('class_type')->toString(), fn ($query, $classType) => $query->where('class_type', $classType))
            ->with('classroom')
            ->orderBy('date')
            ->paginate();

        return SeminarResource::collection($seminars);
    }
}
