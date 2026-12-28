
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HardwareApiController;

// Main application dashboard
Route::get('/', function () {
    return view('hardware.index');
})->name('hardware.index');

// Reverse geocoding API
Route::post(
    '/reverse-geocode',
    [HardwareApiController::class, 'reverseGeocode']
)->name('location.reverse');

// Image upload API
Route::post(
    '/photos',
    [HardwareApiController::class, 'store']
)->name('photos.store');
