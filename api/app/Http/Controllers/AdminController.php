<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{

    // Show Dashboard
    public function ShowDashboard() {
        return view('components.dashboard'
            // return view('users.register');

    );
    }

    // Show all listings
    public function index() {        
        return view('trips.index', [
             'trips' => Trip::latest()->paginate(6)
         ]);
     }
     public function TripShow() {
            return Trip::all();     
     }
 
     //Show single listing
     public function show(Trip $trip) {
         return view('trips.show', [
             'trip' => $trip
         ]);
     }
 
     // Show Create Form
     public function createTrip() {
         return view('trips.create');
     }
 
     // Store Trip Data
     public function storeTrip(Request $request) {
         $formFields = $request->validate([
            'tripName' => ['required', Rule::unique('trips', 'tripName')],
            'location' => 'required', 
            'rating'  => 'required', 
            'site' => 'required', 
            'minAge' => 'required', 
            'maxAge' => 'required', 
            'minPrice' => 'required',
            'couplePrice' => 'required',
            'soloPrice' => 'required', 
            'species' => 'required', 
            'tripAdvise' => 'required', 
            'tripIncludes' => 'required', 
            'tripExcludes' => 'required', 
            'itinerary' => 'required', 
            'tripOverview' => 'required', 
            'description' => 'required',
            'tripImage' => 'required', 
            'shortDescription' => 'required',
            'trending' => 'required',
         ]);
 
         if($request->hasFile('tripImage')) {
            $formFields['tripImage'] = $request->file('tripImage')->store('tripImages','public');
          }
 
         $formFields['user_id'] = auth()->id();
 
         Trip::create($formFields);
 
         return redirect('/admin/trips')->with('message', 'Trip created successfully!');
     }
 
     // Show Edit Form
     public function edit(Trip $trip) {
         return view('trips.edit', ['trip' => $trip]);
     }
 
     // Update Listing Data
     public function update(Request $request, Trip $trip) {
                  
         $formFields = $request->validate([
            'tripName' => ['required'],
            'location' => 'required', 
            'rating'  => 'required', 
            'site' => 'required', 
            'minAge' => 'required', 
            'maxAge' => 'required', 
            'minPrice' => 'required',
            'couplePrice' => 'required',
            'soloPrice' => 'required', 
            'species' => 'required', 
            'tripAdvise' => 'required', 
            'tripIncludes' => 'required', 
            'tripExcludes' => 'required', 
            'itinerary' => 'required', 
            'tripOverview' => 'required', 
            'description' => 'required',
            'tripImage' => 'required', 
            'shortDescription' => 'required',
            'trending' => 'required',
         ]);
 
         if($request->hasFile('tripImage')){
            $formFields['tripImage'] = $request->file('tripImage')->store('tripImages','public');
          }
 
         $trip->update($formFields);
 
         return back()->with('message', 'Trip updated successfully!');
     }
 
     // Delete Listing
     public function destroy(Trip $trip) {
                 
         if($trip->tripImage && Storage::disk('public')->exists($trip->tripImage)) {
             Storage::disk('public')->delete($trip->tripImage);
         }
         $trip->delete();
         return redirect('/admin/trips')->with('message', 'Trip deleted successfully');
     }

     


    //  USER SECTION
     // Show Register/Create Form
     public function create() {
        return view('users.register');
    }

    // Create New User
    public function store(Request $request) {
        $formFields = $request->validate([
            'name' => ['required', 'min:3'],
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'password' => 'required|confirmed|min:6'
        ]);

        // Hash Password
        $formFields['password'] = bcrypt($formFields['password']);

        // Create User
        $user = User::create($formFields);

        // Login
        auth()->login($user);

        return redirect('/')->with('message', 'User created and logged in');
    }

    // Logout User
    public function logout(Request $request) {
        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('message', 'You have been logged out!');

    }

    // Show Login Form
    public function login() {
        return view('users.login');
    }

    // Authenticate User
    public function authenticate(Request $request) {
        $formFields = $request->validate([
            'email' => ['required', 'email'],
            'password' => 'required'
        ]);

        if(auth()->attempt($formFields)) {
            $request->session()->regenerate();

            return redirect('/')->with('message', 'You are now logged in!');
        }

        return back()->withErrors(['email' => 'Invalid Credentials'])->onlyInput('email');
    }

 
}
