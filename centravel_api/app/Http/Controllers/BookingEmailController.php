<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookingEmailController extends Controller
{
    function bookingEmailSender()
    {
        return view('bookings.booking_email');
    }
}
