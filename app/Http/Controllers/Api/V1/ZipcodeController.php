<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Zipcode;
use Illuminate\Http\JsonResponse;

class ZipcodeController extends Controller
{
    public function show(Zipcode $zipcode): JsonResponse
    {
        return response()->json(['data' => [
            'zipcode' => $zipcode->zipcode,
            'city' => $zipcode->city,
            'state' => $zipcode->state,
        ]]);
    }
}
