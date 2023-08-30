<?php

namespace App\Http\Controllers\Admin;

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Trip;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){

    $totalTrips = Trip::count();    
    $totalUsers = User::count();

    $todayDate = Carbon::now()->format('y-m-d');
    $thisMonth = Carbon::now()->format('m');
    $thisYear = Carbon::now()->format('y');
    

    $totalBookings = Booking::count();
    $todayBooking = Booking::whereDate('date', '=', $todayDate)->count();
    $pendingBooking = Booking::where('bookingStatus', '=', 'Pending')->count();
    $thisMonthBooking = Booking::whereMonth('date', '=' ,$thisMonth)->count();
    $completeBooking = Booking::where('bookingStatus', '=' , 'Completed')->count();
    $confirmedBooking = Booking::where('bookingStatus', '=', 'Confirmed')->count();    

    return view('users.dashboard', compact('totalTrips', 'totalUsers', 'totalBookings', 'todayBooking', 'thisMonthBooking', 'pendingBooking', 'completeBooking', 'confirmedBooking'));
    }
}
