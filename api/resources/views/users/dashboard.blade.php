<x-layout>        
    <div class="flex gap-5 w-full">
        <div class="bg-[#DC3546] w-full py-[20px]">
            <h2>Today's Bookings</h2>
            <p>{{$todayBooking}}</p>
        </div>
        <div class="bg-[#FFC109] w-full py-[20px]">
            <h2>This Month Bookings</h2>
            <p>{{$thisMonthBooking}}</p>
        </div> 

    <div class="bg-[#DC3546] w-full py-[20px]">
        <h2>Pending Bookings</h2>
        <p>{{$pendingBooking}}</p>
    </div>

    <div class="bg-[#0D6EFD] flex gap-2 text-center w-full py-[20px] rounded-lg items-center">
        <h2>Confirmed Bookings</h2>
        <p class="text-[30px]">{{$confirmedBooking}}</p>
    </div>

    <div class="bg-[#198754] w-full py-[20px]">
        <h2>Completed Bookings</h2>
        <p>{{$completeBooking}}</p>
    </div>
 
    {{-- <div>
        <h2>Pending Trips</h2>
        <p>{{$pendingTrips}}</p>
    </div> --}}
</div>
</x-layout>