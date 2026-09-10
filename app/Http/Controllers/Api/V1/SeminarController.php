<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\SeminarResource;
use App\Models\School;
use App\Models\Scopes\ExcludesSandboxScope;
use App\Models\Scopes\ExcludesSandboxSeminarsScope;
use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SeminarController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $isSandbox = $request->user()->sandbox;

        $query = Seminar::query()
            ->where('cancelled', false)
            ->where('full', false)
            ->where('date', '>=', now())
            ->when($request->integer('classroom_id'), fn ($query, $classroomId) => $query->where('classroom_id', $classroomId))
            ->when($request->string('class_type')->toString(), fn ($query, $classType) => $query->where('class_type', $classType))
            ->with(['classroom' => fn ($q) => $isSandbox ? $q->withoutGlobalScope(ExcludesSandboxScope::class) : $q])
            ->orderBy('date');

        if ($isSandbox) {
            $sandboxId = School::sandboxId();

            $query->withoutGlobalScope(ExcludesSandboxSeminarsScope::class)
                ->whereHas('classroom', fn ($q) => $q->withoutGlobalScope(ExcludesSandboxScope::class)->where('school_id', $sandboxId));
        }

        return SeminarResource::collection($query->paginate());
    }
}
