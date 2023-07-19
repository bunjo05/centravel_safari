<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request){
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'date' => 'required',
            'time' => 'required',
            'travellerNumber' => 'required',
            'children' => 'required',
            'country' =>'required',
            'bookingStatus' => 'required|in:Pending,Confirmed,Completed',
            'minPrice' => 'required'
            // 'totalChildrenPrice'=>'required',
            // 'totalAmount' => 'required',
            // 'grandTotalAmount'=>'required'
        ]);
        return Booking::create($request->all());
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
            'bookingStatus' => 'required'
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
