<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvailabilitySlotController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/register', [AuthController::class, 'showRegister'])
    ->middleware('guest')
    ->name('register');
Route::post('/register', [AuthController::class, 'register'])
    ->middleware('guest');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth');
Route::get('/availability/create', [AvailabilitySlotController::class, 'create'])
    ->middleware('auth');
Route::post('/availability', [AvailabilitySlotController::class, 'store'])
    ->middleware('auth');
Route::get('/availability', [AvailabilitySlotController::class, 'index'])
    ->middleware('auth')
    ->name('availability.index');
Route::get('/availability/{id}/edit', [AvailabilitySlotController::class, 'edit'])
    ->middleware('auth');
Route::put('/availability/{id}', [AvailabilitySlotController::class, 'update'])
    ->middleware('auth');
Route::delete('/availability/{id}', [AvailabilitySlotController::class, 'destroy'])
    ->middleware('auth');
Route::middleware('auth')->group(function () {
    Route::get('/appointments', [AppointmentController::class, 'index'])
        ->name('appointments.index');
    Route::get('/appointments/create', [AppointmentController::class, 'create'])
        ->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])
        ->name('appointments.store');
    Route::get('/appointments/history', [AppointmentController::class, 'history'])
        ->name('appointments.history');
    Route::patch('/appointments/{id}/cancel', [AppointmentController::class, 'cancel'])
        ->name('appointments.cancel');


    Route::get('/appointments/{id}/edit', [AppointmentController::class, 'edit'])
        ->name('appointments.edit');
    Route::put('/appointments/{id}', [AppointmentController::class, 'update'])
        ->name('appointments.update');
    Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy'])
        ->name('appointments.destroy');
});