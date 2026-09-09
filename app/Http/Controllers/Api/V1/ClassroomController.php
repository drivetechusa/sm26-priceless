<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\ClassroomResource;
use App\Models\Classroom;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ClassroomController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $classrooms = Classroom::active()->with('zipcode')->orderBy('name')->get();

        return ClassroomResource::collection($classrooms);
    }
}
