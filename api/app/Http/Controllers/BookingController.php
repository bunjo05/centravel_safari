<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Trip;
use Illuminate\Http\Request;

class BookingController extends Controller
{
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
       
        return redirect('/trips')->with('message', 'Booking made successfully');
    }

    // Show Booking Page
    public function index() {
        return view('bookings.index', [
            'bookings' => Booking::paginate(5)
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
        return redirect('/admin/bookings')->with('message', 'Booking updated successfully!');
    }

    // Delete Booking
    public function destroy(Booking $booking){
       $booking->delete();
       return redirect('/bookings')->with('message', "Booking deleted successfully");
    }
}
