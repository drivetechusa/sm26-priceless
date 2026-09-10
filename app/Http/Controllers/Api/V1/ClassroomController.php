<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\ClassroomResource;
use App\Models\Classroom;
use App\Models\School;
use App\Models\Scopes\ExcludesSandboxScope;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ClassroomController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Classroom::active()->with('zipcode')->orderBy('name');

        if ($request->user()->sandbox) {
            $query->withoutGlobalScope(ExcludesSandboxScope::class)->where('school_id', School::sandboxId());
        }

        return ClassroomResource::collection($query->get());
    }
}
