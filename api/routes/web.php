<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\SpeciesController;
use App\Http\Controllers\TermsController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// use App\Models\Listing;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Common Resource Routes:
// index - Show all listings
// show - Show single listing
// create - Show form to create new listing
// store - Store new listing
// edit - Show form to edit listing
// update - Update listing
// destroy - Delete listing  

// All Listings
Route::get('/trips', [TripController::class, 'index'])->middleware('auth');

// Show Create Trip Form
Route::get('/trips/create', [TripController::class, 'create'])->middleware('auth');
// Store Trip Data
Route::post('/trips', [TripController::class, 'store'])->middleware('auth');
// Show Edit Form
Route::get('/trips/{trip}/edit', [TripController::class, 'edit'])->middleware('auth');
// Update Trip
Route::put('/trips/{trip}', [TripController::class, 'update'])->middleware('auth');
// Delete Trip
Route::delete('/trips/{trip}', [TripController::class, 'destroy'])->middleware('auth');
// Manage Trips
Route::get('/trips/manage', [TripController::class, 'manage'])->middleware('auth');
// Single Trip
Route::get('/trips/{trip}', [TripController::class, 'show']);

// DASHBOARD ROUTES
Route::get('/', [DashboardController::class, 'index'])->middleware('auth');

// Show Register/Create Form
Route::get('/add-admin', [UserController::class, 'create'])->middleware('auth');
// Show Users
Route::get('/users', [UserController::class, 'userShow'])->middleware('auth');
// Delete User
Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware('auth');
// Show Edit Form
Route::get('/users/{user}/edit', [UserController::class, 'edit'])->middleware('auth');
// Update User
Route::put('/users/{user}', [UserController::class, 'update'])->middleware('auth');
// Create New User
Route::post('/users', [UserController::class, 'store']);
// Log User Out
Route::post('/logout', [UserController::class, 'logout'])->middleware('auth');
// Show Login Form
Route::get('/login', [UserController::class, 'login'])->name('login')->middleware('guest');
// Log In User
Route::post('/users/authenticate', [UserController::class, 'authenticate']);

// Bookings Sections
Route::get('/bookings', [BookingController::class, 'index'])->middleware('auth');
// Single Booking
Route::get('/bookings/{booking}', [BookingController::class, 'show'])->middleware('auth');
// Delete Booking
Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->middleware('auth');
// Show Edit Form
Route::get('/bookings/{booking}/edit', [BookingController::class, 'edit'])->middleware('auth');
// Update Booking
Route::put('/bookings/{booking}', [BookingController::class, 'update'])->middleware('auth');


// Messages Section
Route::get('/contacts', [ContactController::class, 'index'])->middleware('auth');

// Single Message
Route::get('/contacts/{contact}', [ContactController::class, 'show'])->middleware('auth');

// Delete Message
Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->middleware('auth');

// Update Status
Route::put('/contacts/{contact}', [ContactController::class, 'update'])->middleware('auth');


// Chat Section
Route::get('/chats', [ChatController::class, 'index'])->middleware(('auth'));

// Single Chat
Route::get('/chats/{chat}', [ChatController::class, 'show'])->middleware('auth');

// Delete Chat
Route::delete('/chats/{chat}', [ChatController::class, 'destroy'])->middleware('auth');

// Update Status
Route::put('chats/{chat}', [ChatController::class, 'update'])->middleware('auth');


// Terms & Conditions
Route::get('/terms', [TermsController::class, 'index'])->middleware('auth');

Route::post('/terms/create', [TermsController::class, 'store'])->middleware('auth');



// Species Section
Route::get('/species', [SpeciesController::class, 'index'])->middleware('auth');

// Post Specie
Route::post('species', [SpeciesController::class, 'store'])->middleware('auth');

// Show Create Trip Form
Route::get('/species/create', [SpeciesController::class, 'create'])->middleware('auth');

