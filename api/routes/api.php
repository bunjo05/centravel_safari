<?php
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SpeciesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TripController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
// All Trips
Route::get('/trips', [TripController::class, 'TripShow']);

// Single Trip
Route::get('/trips/{trip}', [TripController::class, 'apiShowTrip']);

Route::get('/species', [SpeciesController::class, 'SpecieShow']);

// Booking Route
Route::post('/bookings', [HomeController::class, 'store']);

Route::get('/trending', [TripController::class, 'TripTrending']);

// Contact Form Route
Route::post('/contact', [ContactController::class, 'store']);

// Chat Form Route
Route::post("/chat", [ChatController::class, 'store']);


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

