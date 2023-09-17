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
        $westernTrip = Trip::where('region', '=', 'Western Uganda')->count();
        $easternTrip = Trip::where('region', '=', 'Eastern Uganda')->count();
        $northernTrip = Trip::where('region', '=', 'Northern Uganda')->count();
        $centralTrip = Trip::where('region', '=', 'Central Uganda')->count();
        return view('frontend.index', compact('westernTrip', 'easternTrip', 'northernTrip', 'centralTrip'));
    }

    public function TripCount() {
       
        // $totalTrips = Trip::count();    
        // $totalUsers = User::count();
        // $westernTrip = Trip::where('location', '=', 'Western Uganda')->count();

        return view('frontend.index', [
            'trips' => Trip::latest()->filter(request(['region']))->paginate(10)
        ]);
     }

    // Show Single Trip
    public function show(Trip $trip) {
        return view('frontend.show', [
            'trip' => $trip
        ]);
    }

    // Show About Uganda
    public function aboutUganda(Request $request) {
        return view('uganda.aboutUganda');
    }

    // Store Booking
    public function store(Trip $trip) {

        $booking = new Booking();
        $booking->trip_id = $trip->id;
        $booking->name = request()->name;
        $booking->phone = request()->phone;
        $booking->email = request()->email;
        $booking->date = request()->date;
        $booking->time = request()->time;
        $booking->travellerNumber = request()->travellerNumber;
        $booking->children = request()->children;
        $booking->country = request()->country;
        $booking->bookingStatus = "Pending";
        $booking->paymentMode = "Cash on Arrival";

        $booking->save();
       
        return redirect('/')->with('message', 'Booking created successfully');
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
