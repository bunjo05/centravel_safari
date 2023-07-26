<x-layout>        
    <div class="flex gap-5 w-full">
    <div class="bg-[#0D6EFD] flex gap-2 text-center w-full py-[20px] rounded-lg items-center">
        <h2>Total Trips</h2>
        <p class="text-[30px]">{{$totalTrips}}</p>
    </div>
    <div class="bg-[#198754] w-full py-[20px]">
        <h2>Total Bookings</h2>
        <p>{{$totalBookings}}</p>
    </div>
    <div class="bg-[#FFC109] w-full py-[20px]">
        <h2>This Month Bookings</h2>
        <p>{{$thisMonthBooking}}</p>
    </div>
    <div class="bg-[#DC3546] w-full py-[20px]">
        <h2>Total Users</h2>
        <p>{{$totalUsers}}</p>
    </div>
    <div class="bg-[#DC3546] w-full py-[20px]">
        <h2>Booking Today</h2>
        <p>{{$todayBooking}}</p>
    </div>
    {{-- <div>
        <h2>Pending Trips</h2>
        <p>{{$pendingTrips}}</p>
    </div> --}}
</div>
</x-layout>