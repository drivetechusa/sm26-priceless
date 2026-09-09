<?php

use App\Http\Controllers\Api\V1\ClassroomController;
use App\Http\Controllers\Api\V1\CourseTypeController;
use App\Http\Controllers\Api\V1\EnrollmentController;
use App\Http\Controllers\Api\V1\PickupLocationController;
use App\Http\Controllers\Api\V1\SeminarController;
use App\Http\Controllers\Api\V1\ZipcodeController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    Route::middleware('abilities:read')->group(function () {
        Route::get('course-types', [CourseTypeController::class, 'index']);
        Route::get('classrooms', [ClassroomController::class, 'index']);
        Route::get('seminars', [SeminarController::class, 'index']);
        Route::get('pickup-locations', [PickupLocationController::class, 'index']);
        Route::get('zipcodes/{zipcode}', [ZipcodeController::class, 'show']);
    });

    Route::post('enrollments', [EnrollmentController::class, 'store'])
        ->middleware(['abilities:enroll', 'throttle:enrollments']);
});
