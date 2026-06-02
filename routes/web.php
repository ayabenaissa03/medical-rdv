<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppointmentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/locale/{locale}', function ($locale) {
    if (! in_array($locale, ['en', 'fr'])) {
        abort(404);
    }

    return redirect()->back()
        ->withCookie(cookie('locale', $locale, 60 * 24 * 30, '/', null, false, false));
})->name('locale.switch');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/doctors', function () {
    $doctors = [
        ['name' => 'Dr. Leila Fassi', 'specialty' => 'Dentistry', 'email' => 'leila.fassi@medibook.test'],
        ['name' => 'Dr. Hassan Idrissi', 'specialty' => 'Cardiology', 'email' => 'hassan.idrissi@medibook.test'],
        ['name' => 'Dr. Mehdi Squalli', 'specialty' => 'General Medicine', 'email' => 'mehdi.squalli@medibook.test'],
    ];

    return view('doctors.index', compact('doctors'));
})->middleware(['auth', 'verified'])->name('doctors.index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::patch('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::resource('appointments', AppointmentController::class);
    Route::get('/search-appointments', [AppointmentController::class, 'search']);
});

require __DIR__.'/auth.php';
