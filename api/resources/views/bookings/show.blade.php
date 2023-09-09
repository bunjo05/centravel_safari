<x-layout>
    <div class="px-[30px]">
    <a href="/bookings" class="inline-block text-black ml-4 mb-4"><i class="fa-solid fa-arrow-left"></i> Back
    </a>
    
    <div class="flex justify-between pb-[50px]">
        <div class="flex items-center text-[30px] font-bold">
        <h2>Booking #{{$booking->id}}</h2>
        </div> 
        <div class="font-bold flex flex-col items-right">
            <h2 class="uppercase">Centravel Safaris Uganda</h2>
            <p>Plot 3118, Plot 206</p>
            <p>Kampala - Uganda</p>
        </div>
    </div>

    <h3 class="pb-[20px] uppercase font-bold">Bill To;</h3>
    <div class="flex flex-col gap-[1px] pb-[25px]">
    <p class="uppercase font-bold">{{$booking->name}}</p>
    <p>{{$booking->email}}</p>
    <p>{{$booking->phone}}</p>
    </div>

    <table class="min-w-full bg-white  border-b-2 border-b-[#000] mb-[10px]">
        <thead class="bg-gray-800 text-white rounded-lg">
          <tr>
            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">ID</th>
            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Trip Name</th>
            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Travellers</th>
            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Days</td>
            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Rate</td>
                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Amount</td>
          </tr>
        </thead>
        <tbody class="text-gray-700">
            <tr>
              <td class=" text-left py-3 px-4">{{$booking->id}}</td>
              <td class="text-left py-3 px-4">  {{$booking->trip->tripName}}</td>
              <td class="text-left py-3 px-4">
                <ul>
                    <li>Adults: ({{$booking->travellerNumber}} * ${{$booking->trip->minPrice}})</li>
                @if ($booking->children <= 0)
                    <li class="hidden">Children: ({{$booking->children}} * ${{$booking->trip->minPrice}})</li>
                  @else
                  <li>Children: ({{$booking->children}} * ${{$booking->trip->minPrice}})</li>
                  @endunless
                </ul>
            </td>
            <td class="text-left py-3 px-4">{{$booking->trip->minDays}}</td>
            <td class="text-left py-3 px-4">${{$booking->trip->minPrice}}</td>

            @if ($booking->children <= 0)
            <td class="text-left py-3 px-4">${{$booking->trip->minPrice * $booking->travellerNumber}}</td>
            @else
            <td class="text-left py-3 px-4">${{$booking->trip->minPrice * $booking->travellerNumber + $booking->children * $booking->trip->minPrice}}</td>
            @endunless
          </tr>
          </tbody>       
          </table>

          <div class="flex items-center justify-between mb-[10px]">
            <div>
              <h2>Mode of Payment</h2>
              <div class="flex items-center">
              <p class="pt-[4px] font-bold">***</p>
              <p class="font-bold uppercase text-gray-800 ">{{$booking->paymentMode}}</p>
              <p class="pt-[4px] font-bold">***</p>
            </div>
            </div>
           
          <div>
              <div class="flex justify-between items-center">
                <h2>Subtotal</h2>
                @if ($booking->children <= 0)
                <p class="text-left py-3 px-4">${{$booking->trip->minPrice * $booking->travellerNumber}}</p>
                @else
                <p class="text-left py-3 px-4">${{$booking->trip->minPrice * $booking->travellerNumber + $booking->children * $booking->trip->minPrice}}</p>
                @endunless              
              </div>

            <div class="flex justify-between items-center">
                <h2>Tax (18%)</h2>
                @if ($booking->children <= 0)
              <p class="text-left py-3 px-4">${{$booking->trip->minPrice * $booking->travellerNumber * 0.18}}</p>
              @else
              <p class="text-left py-3 px-4">${{$booking->trip->minPrice * $booking->travellerNumber * 0.18 + $booking->children * $booking->trip->minPrice  * 0.18}}</p>
              @endunless 
            </div>

            <div class="flex justify-between border-y-gray-800 border-y-2 items-center">
              <h2>Grand Total</h2>         

              <div class="font-bold">
              @if ($booking->children <= 0)
              <p class="text-left py-3 px-4">${{$booking->trip->minPrice * $booking->travellerNumber * 0.18 + $booking->trip->minPrice * $booking->travellerNumber + $booking->children * $booking->trip->minPrice}}</p>
              @else
              <p class="text-left py-3 px-4">${{$booking->trip->minPrice * $booking->travellerNumber * 0.18 + $booking->children * $booking->trip->minPrice  * 0.18 + $booking->trip->minPrice * $booking->travellerNumber + $booking->children * $booking->trip->minPrice}}</p>
              @endunless 
            </div>
            </div>
          </div>
          </div>

          <table class="min-w-full bg-white  border-b-2 border-b-[#000] mb-[10px]">
            <thead class="bg-gray-800 text-white rounded-lg">
    <tr>
    <th>Includes</th>
    <th>Excludes</th>
  </tr>
  </thead>
  <tbody class="text-gray-700">
    <tr>      
      <td>
        <x-includesListing :tripIncludesCsv="$booking->tripIncludes"/>
        </td>
      <td> 
        <x-excludesListing :tripExcludesCsv="$booking->tripExcludes"/>
        </td>
    </tr>
  </tbody>
 </table>        

            

        <div class="flex justify-end gap-1 items-center">
          <p class="pt-[4px] font-bold">*****</p>
          @if($booking->date <= now()->toDateTimeString())
          <p class="uppercase font-bold">{{$booking->bookingStatus = "Completed"}}</p>
             @else
          <p class="uppercase font-bold">{{$booking->bookingStatus}}</p>
          @endunless
          <p class="pt-[4px] font-bold">*****</p>
        </div>

        <div class="italic">
          <h2 class="font-bold italic">Terms & Conditions</h2>
          <ul>
            {{-- <li>Your contract in respect of your holiday is made with CENTRAVEL SAFARIS (‘the Company‘), registered in Uganda and all bookings are subject to these terms and conditions.</li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li> --}}
          </ul>
           </div>
        </div>

</x-layout>