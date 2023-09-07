<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Trip;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request, Trip $trip){
       $formFields = $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'date' => 'required',
            'time' => 'required',
            'travellerNumber' => 'required',
            'children' => 'required',
            'country' =>'required',
            'bookingStatus' => 'required|in:Pending,Confirmed,Completed,Canceled',
            'paymentMode' => '',
            'trip_id' => request($trip->tripName)
        ]);

        // $formFields('trip_id');

        Booking::create($formFields);

        return redirect('/')->with('message', 'Booking placed successfully.');
    }

    // Show Booking Page
    public function index() {
        return view('bookings.index', [
            'bookings' => Booking::paginate(6)
        ]);
    }

    // Show Single Booking
    public function show(Booking $booking) {
        return view('bookings.show', [
            'booking' => $booking
        ]);   
    }

    // Show Edit Form
    public function edit(Booking $booking) {
        return view('bookings.edit', ['booking' => $booking]);
    }

    public function update(Request $request, Booking $booking){
        $formFields = $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'date' => 'required',
            'time' => 'required',
            'travellerNumber' => 'required',
            'children' => 'required',
            'country' =>'required',
            'bookingStatus' => 'required',
            'paymentMode' => 'required'
        ]);
        $booking->update($formFields);
        return redirect('/bookings')->with('message', 'Booking updated successfully!');
    }

    // Delete Booking
    public function destroy(Booking $booking){
       $booking->delete();
       return redirect('/bookings')->with('message', "Booking deleted successfully");
    }
}
