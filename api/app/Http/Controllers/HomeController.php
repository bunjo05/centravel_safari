<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\Booking;
use App\Models\Contact;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        return view('frontend.tours', [
            'trips' => Trip::paginate(8)
        ]);        
    }

    // Show Single Trip
    public function show(Trip $trip) {
        return view('frontend.show', [
            'trip' => $trip
        ]);
    }

    // Store Booking
    public function store(Request $request) {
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
            'paymentMode' => ''
        ]);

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
