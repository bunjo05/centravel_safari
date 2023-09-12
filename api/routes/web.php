<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExcludesController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IncludesController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SpeciesController;
use App\Http\Controllers\SubscribeController;
use App\Http\Controllers\SuitableController;
use App\Http\Controllers\TermsController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\TripTypeController;
use App\Http\Controllers\UserController;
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


// Frontend Section
Route::get('/', [HomeController::class, 'homePage']);

Route::get('/about-us', function () {
    return view('frontend.about');
});

Route::get('/trips', [HomeController::class, 'index']);
// Single Trip
Route::get('/trips/{trip:slug}', [HomeController::class, 'show']);


// Contact Form Route
Route::get('/contact', [HomeController::class, 'contactPage']);

// About Uganda
Route::get('/about-uganda', [HomeController::class, 'aboutUganda']);

// Store contact form Data
Route::post('/contact', [HomeController::class, 'storeContact'])->name('contact');




// Show Create Trip Type Form
Route::get('/admin/trip-type/create', [TripTypeController::class, 'create'])->middleware('auth');
// Store Trip Data
Route::post('/admin/trip-type', [TripTypeController::class, 'store'])->middleware('auth');
// Show All Trip Types Data
Route::get('/admin/trip-type', [TripTypeController::class, 'index'])->middleware('auth');

Route::put('/admin/trip-type/{trip-type}', [TripTypeController::class, 'update'])->middleware('auth');

Route::get('/admin/trip-type/{tripType}/edit', [TripTypeController::class, 'edit'])->middleware('auth');

Route::delete('/admin/trip-type/{tripType}', [TripTypeController::class, 'destroy'])->middleware('auth');

// Show Create Trip Type Form
Route::get('/admin/suitable/create', [SuitableController::class, 'create'])->middleware('auth');

Route::get('/admin/suitables', [SuitableController::class, 'index'])->middleware('auth');
// Store Trip Data
Route::post('/admin/suitable', [SuitableController::class, 'store'])->middleware('auth');

Route::get('/admin/suitables/{suitable}/edit', [SuitableController::class, 'edit'])->middleware('auth');

Route::delete('/admin/suitables/{suitable}', [SuitableController::class, 'destroy'])->middleware('auth');


// Show Create Trip Type Form
Route::get('/admin/include/create', [IncludesController::class, 'create'])->middleware('auth');
// Store Trip Data
Route::post('/admin/include', [IncludesController::class, 'store'])->middleware('auth');
// Show All Includes
Route::get('/admin/includes', [IncludesController::class, 'index'])->middleware('auth');

Route::put('/admin/includes/{includes}', [IncludesController::class, 'update'])->middleware('auth');

Route::get('/admin/includes/{include}/edit', [IncludesController::class, 'edit'])->middleware('auth');

Route::delete('/admin/includes/{include}', [IncludesController::class, 'destroy'])->middleware('auth');


// Show Create Site Form
Route::get('/admin/sites/create', [SiteController::class, 'create'])->middleware('auth');
// Store Trip Data
Route::post('/admin/sites', [SiteController::class, 'store'])->middleware('auth');
// Show All Includes
Route::get('/admin/sites', [SiteController::class, 'index'])->middleware('auth');


// Show Create Trip Type Form
Route::get('/admin/excludes/create', [ExcludesController::class, 'create'])->middleware('auth');
// Store Trip Data
Route::post('/admin/exclude', [ExcludesController::class, 'store'])->middleware('auth');
// All Excludes
Route::get('/admin/excludes', [ExcludesController::class, 'index'])->middleware('auth');

Route::delete('/admin/excludes/{exclude}', [ExcludesController::class, 'destroy'])->middleware('auth');


// Show Region Form
Route::get('/admin/regions/create', [RegionController::class, 'create'])->middleware('auth');
// Store Trip Data
Route::post('/admin/region', [RegionController::class, 'store'])->middleware('auth');
// All Excludes
Route::get('/admin/regions', [RegionController::class, 'index'])->middleware('auth');

Route::put('/admin/regions/{region}', [RegionController::class, 'update'])->middleware('auth');

Route::get('/admin/regions/{region}/edit', [RegionController::class, 'edit'])->middleware('auth');



// Subscribe
Route::post('/subscribe', [SubscribeController::class, 'store'])->name('subscribe');

Route::get('/admin/subscribe', [SubscribeController::class, 'index'])->middleware('auth');

Route::delete('/admin/subscribe/{subscribe}', [SubscribeController::class, 'destroy'])->middleware('auth');

// All Listings
Route::get('/admin/trips', [TripController::class, 'index'])->middleware('auth');

// Show Create Trip Form
Route::get('/admin/trips/create', [TripController::class, 'create'])->middleware('auth');
// Store Trip Data
Route::post('/admin/trips', [TripController::class, 'store'])->middleware('auth')->name('addTrip');
// Show Edit Form
Route::get('/admin/trips/{trip}/edit', [TripController::class, 'edit'])->middleware('auth');
// Update Trip
Route::put('/admin/trips/{trip}', [TripController::class, 'update'])->middleware('auth');
// Delete Trip
Route::delete('/admin/trips/{trip}', [TripController::class, 'destroy'])->middleware('auth');
// Manage Trips
Route::get('/admin/trips/manage', [TripController::class, 'manage'])->middleware('auth');
// Single Trip
Route::get('/admin/trips/{trip}', [TripController::class, 'show']);

// DASHBOARD ROUTES
Route::get('/admin/dashboard', [DashboardController::class, 'index'])->middleware('auth');

// Show Register/Create Form
Route::get('/admin/add-admin', [UserController::class, 'create'])->middleware('auth');
// Show Users
Route::get('/admin/users', [UserController::class, 'userShow'])->middleware('auth');
// Delete User
Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->middleware('auth');
// Show Edit Form
Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])->middleware('auth');
// Update User
Route::put('/admin/users/{user}', [UserController::class, 'update'])->middleware('auth');
// Create New User
Route::post('/admin/users', [UserController::class, 'store']);
// Log User Out
Route::post('/logout', [UserController::class, 'logout'])->middleware('auth');
// Show Login Form
Route::get('/admin/login', [UserController::class, 'login'])->name('login')->middleware('guest');
// Log In User
Route::post('/admin/users/authenticate', [UserController::class, 'authenticate']);


// ADMIN BOOKING ROUTES
Route::get('/admin/bookings', [BookingController::class, 'index'])->middleware('auth');
Route::get('/admin/bookings/{booking}', [BookingController::class, 'show'])->middleware('auth');
Route::delete('/admin/bookings/{booking}', [BookingController::class, 'destroy'])->middleware('auth');
Route::get('/admin/bookings/{booking}/edit', [BookingController::class, 'edit'])->middleware('auth');
Route::put('/admin/bookings/{booking}', [BookingController::class, 'update'])->middleware('auth');


// CLIENT BOOKING ROUTES
Route::post('/booking/{trip}', [BookingController::class, 'store'])->name('booking');
Route::get('/booking', [BookingController::class, 'show']);


// Messages Section
Route::get('/admin/contacts', [ContactController::class, 'index'])->middleware('auth');

// Single Message
Route::get('/admin/contacts/{contact}', [ContactController::class, 'show'])->middleware('auth');

// Delete Message
Route::delete('/admin/contacts/{contact}', [ContactController::class, 'destroy'])->middleware('auth');

// Update Status
Route::put('/admin/contacts/{contact}', [ContactController::class, 'update'])->middleware('auth');


// Chat Section
Route::get('/admin/chats', [ChatController::class, 'index'])->middleware(('auth'));

// Single Chat
Route::get('/admin/chats/{chat}', [ChatController::class, 'show'])->middleware('auth');

// Delete Chat
Route::delete('/admin/chats/{chat}', [ChatController::class, 'destroy'])->middleware('auth');

// Update Status
Route::put('/adminchats/{chat}', [ChatController::class, 'update'])->middleware('auth');


// Terms & Conditions
Route::get('/admin/terms', [TermsController::class, 'index'])->middleware('auth');

Route::post('/admin/terms/create', [TermsController::class, 'store'])->middleware('auth');



// Species Section
Route::get('/admin/species', [SpeciesController::class, 'index'])->middleware('auth');

// Post Specie
Route::post('/admin/species', [SpeciesController::class, 'store'])->middleware('auth');

// Show Create Trip Form
Route::get('/admin/species/create', [SpeciesController::class, 'create'])->middleware('auth');

Route::put('/admin/species/{specie}', [SpeciesController::class, 'update'])->middleware('auth');

Route::get('/admin/species/{specie}/edit', [SpeciesController::class, 'edit'])->middleware('auth');

Route::delete('/admin/species/{specie}', [SpeciesController::class, 'destroy'])->middleware('auth');