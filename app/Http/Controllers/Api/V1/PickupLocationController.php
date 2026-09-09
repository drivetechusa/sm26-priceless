<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\PickupLocationResource;
use App\Models\PickupLocation;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PickupLocationController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return PickupLocationResource::collection(PickupLocation::active()->orderBy('name')->get());
    }
}
