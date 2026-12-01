<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\RuangController;

// CRUD Ruang
Route::apiResource('ruangs', RuangController::class);

// Booking
Route::post('/bookings', [BookingController::class, 'store']);

// Pembatalan booking
Route::post('/bookings/{booking}/cancel', [
    BookingController::class,
    'cancel'
]);

Route::get('/ruang/{id}/ketersediaan', [RuangController::class, 'ketersediaan']);
