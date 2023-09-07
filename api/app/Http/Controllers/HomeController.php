<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\User;
use App\Models\Booking;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(Request $request) {

        $trip = Trip::when($request->suitable != null, function ($q) use ($request){
            return $q->where('status_message', $request->suitable);
        });

        return view('frontend.tours', [
            'trips' => Trip::paginate(8), compact('trip')
        ]);        
    }

    public function homePage() {
        $westernTrip = Trip::where('location', '=', 'Western Uganda')->count();
        $easternTrip = Trip::where('location', '=', 'Eastern Uganda')->count();
        $northernTrip = Trip::where('location', '=', 'Northern Uganda')->count();
        $centralTrip = Trip::where('location', '=', 'Central Uganda')->count();


        return view('frontend.index', compact('westernTrip', 'easternTrip', 'northernTrip', 'centralTrip'));
    }

    public function TripCount() {
       
        $totalTrips = Trip::count();    
        $totalUsers = User::count();
        $westernTrip = Trip::where('location', '=', 'Western Uganda')->count();

        return view('frontend.index', compact('westernTrip'));
     }

    // Show Single Trip
    public function show(Trip $trip) {
        return view('frontend.show', [
            'trip' => $trip
        ]);
    }

    // Store Booking
    public function store(Request $request, Trip $trip) {
        $formFields = $request->validate([
            // 'tripName' => 'required',            
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'date' => 'required',
            'time' => 'required',
            'travellerNumber' => 'required',
            'children' => 'required',
            'country' =>'required',
            'bookingStatus' => 'required|in:Pending,Confirmed,Completed,Canceled',
            // 'minPrice' => '',
            'paymentMode' => '',
            // 'trip_id' => 'Hello World'
            // 'trip_id' => Trip::class, 'trip_id', 'id'
            // 'trips_id' => Booking::class, 'trip_id', 'id'
            
        ]);

        // $formFields('trip_id') -> {'Hello World'};

        dd($formFields);
        // $formFields

        // $formFields('trip_id') -> foreign('trip_id');
      
        Booking::create($formFields);
        
        return redirect('/')->with('message', 'Booking create successfully');
    }

    public function contactPage(Request $request) {
        return view('frontend.contact');
    }

    public function storeContact(Request $request) {
        $formFields = $request->validate([
            'names' => 'required',
            'email' => 'required',
            'country' => 'required',
            'subject' => 'required',
            'message' => 'required'
        ]);

        Contact::create($formFields);
        return redirect('/')->with('message', 'Contact form submitted successfully');
    }
    

}
