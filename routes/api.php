<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppointmentController;

Route::get('/appointments', [AppointmentController::class, 'apiIndex']);
Route::post('/appointments', [AppointmentController::class, 'apiStore']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
