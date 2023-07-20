<x-layout>

    <div>
  
      @unless(count($bookings) == 0)
      
      <div class="flex align-end bg-laravel w-[150px] text-[#fff] justify-center text-center py-[5px] rounded-md">
        <a href="/add-admin">
        <button>Add New Booking</button>
        </a>
      </div>
     
  <div class="px-[10px] py-8 w-full">
    <div class="shadow overflow-hidden rounded border-b border-gray-200">
      <table class="min-w-full bg-white">
        <thead class="bg-gray-800 text-white">
          <tr>
            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">ID</th>
            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Full Names</th>
            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Email</th>
            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Trip</th>
            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Status</th>
            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Action</td>
          </tr>
        </thead>
        @foreach($bookings as $booking)
      <tbody class="text-gray-700">
        <tr>
          <td class=" text-left py-3 px-4">{{$booking->id}}</td>
          <td class="text-left py-3 px-4">{{$booking->name}}</td>
          <td class="text-left py-3 px-4">{{$booking->email}}</td>          
          <td class="text-left py-3 px-4">{{$booking->tripName}}</td>
        
          <td class="text-left py-3 px-4"> 
          @if($booking->date <= now()->toDateTimeString())  
            <span class=" bg-[#FF0000] px-[10px] italic rounded-full text-white py-[2px]">{{$booking->bookingStatus == "Canceled"}}</span></li>  
          @elseif ($booking->bookingStatus == "Pending")          
           <span class=" bg-[#F8D636] text-[#000] px-[10px] italic rounded-full py-[2px]">{{$booking->bookingStatus}}</span></li>
          @elseif ($booking->bookingStatus == "Completed")
          <span class=" bg-[#008000] px-[10px] italic rounded-full text-white py-[2px]">{{$booking->bookingStatus}}</span></li>  
          @elseif ($booking->bookingStatus == "Canceled")
          <span class=" bg-[#FF0000] px-[10px] italic rounded-full text-white py-[2px]">{{$booking->bookingStatus}}</span></li>  
          @else
         <span class=" bg-[#A4DD73] px-[10px] italic rounded-full  text-[#000] py-[2px]">{{$booking->bookingStatus}}</span></td>
         @endunless

          <td class="text-left py-3 px-4">
            <ul class="flex gap-5">
              <a href="/bookings/{{$booking->id}}/edit">
                <li>Edit</li>
              </a>

              <a href="/bookings/{{$booking->id}}">
              <li>View</li>
              </a>

              <form method="POST" action="/bookings/{{$booking->id}}">
                @csrf
                @method('DELETE')
                <button class="text-red-500">Delete</button>
              </form>
               
            </ul>
        </td>
        </tr>
       
      </tbody>
      @endforeach
      </table>
    </div>
  </div>
  
      @else
      <p>No bookings found</p>
      @endunless
  
    </div>
  
    <div class="mt-6 p-4">
      {{$bookings->links()}}
    </div>
  </x-layout>