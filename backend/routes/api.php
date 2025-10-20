<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\WorkingHourController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public API routes (no authentication required)
Route::prefix('v1')->group(function () {
    
    Route::get('/services', [ServiceController::class, 'index']);
    Route::get('/services/{id}', [ServiceController::class, 'show']);
    
    Route::get('/available-slots', [BookingController::class, 'getAvailableSlots']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::patch('/bookings/{id}/cancel', [BookingController::class, 'cancel']);
    Route::get('/bookings/{id}/status', [BookingController::class, 'checkStatus']);
    Route::get('/bookings/{id}/token', [BookingController::class, 'getConfirmationToken']);
    Route::get('/appointments/confirm/{token}/{id}', [BookingController::class, 'confirmAppointment'])->name('appointments.confirm');
    
    // Working Hours
    Route::get('/working-hours', [WorkingHourController::class, 'index']);
    Route::get('/working-hours/{dayOfWeek}', [WorkingHourController::class, 'show']);
});

// Admin routes (in a real app, these would be protected)
Route::prefix('v1/admin')->group(function () {
    
    Route::post('/services', [ServiceController::class, 'store']);
    Route::put('/services/{id}', [ServiceController::class, 'update']);
    Route::delete('/services/{id}', [ServiceController::class, 'destroy']);
    
    Route::post('/working-hours', [WorkingHourController::class, 'store']);
    Route::put('/working-hours/{id}', [WorkingHourController::class, 'update']);
    Route::delete('/working-hours/{id}', [WorkingHourController::class, 'destroy']);
    Route::patch('/working-hours/{id}/toggle', [WorkingHourController::class, 'toggle']);
});

