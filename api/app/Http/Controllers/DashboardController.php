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

    $todayDate = Carbon::now()->format('d-m-Y');
    $thisMonth = Carbon::now()->format('m');
    $thisYear = Carbon::now()->format('Y');
    

    $totalBookings = Booking::count();
    $todayBooking = Booking::whereDate('created_at', $todayDate)->count();
    $thisMonthBooking = Booking::whereMonth('created_at', $thisMonth)->count();
    $thisYearBooking = Booking::whereYear('created_at', $thisYear)->count();
    // $pendingTrips = Booking::where('$booking->bookingStatus' == "Pending")->count();
  
    

    return view('users.dashboard', compact('totalTrips', 'totalUsers', 'totalBookings', 'todayBooking', 'thisMonthBooking', 'thisYearBooking'));
    }
}
