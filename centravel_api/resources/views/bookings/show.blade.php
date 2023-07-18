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

    <table class="min-w-full bg-white">
        <thead class="bg-gray-800 text-white">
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
              <td class="text-left py-3 px-4">{{$booking->tripName}}</td>
              <td class="text-left py-3 px-4">
                <ul>
                    <li>Adults: {{$booking->travellerNumber}}</li>
                    <li>Children: {{$booking->children}}</li>
                </ul>
            </td>
            <td class="text-left py-3 px-4">{{$booking->minDays}}</td>
            <td class="text-left py-3 px-4">${{$booking->soloPrice}}</td>
            <td class="text-left py-3 px-4">{{$booking->soloPrice}}*{{$booking->minDays}}</td>
            </tr>
          </tbody>       
          </table>

        <div class="flex justify-end gap-1 items-center">
          <p class="pt-[4px] font-bold">*****</p>
          <p class="uppercase font-bold">{{$booking->bookingStatus}}</p>
          <p class="pt-[4px] font-bold">*****</p>
        </div>
        </div>

</x-layout>