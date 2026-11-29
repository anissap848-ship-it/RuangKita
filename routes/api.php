<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;

Route::post('/bookings', [BookingController::class, 'store']);

Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel']);
