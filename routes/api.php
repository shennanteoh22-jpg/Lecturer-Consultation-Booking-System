<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AvailabilityApiController;
use App\Http\Controllers\Api\AppointmentStatusApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/availability/available', [AvailabilityApiController::class, 'available'])
    ->middleware('auth:sanctum');

Route::get('/appointments/status', [AppointmentStatusApiController::class, 'status'])
    ->middleware('auth:sanctum');