<x-layout>
    <x-card class="p-10 max-w-lg mx-auto">
      <header class="text-center">
        <h2 class="text-2xl font-bold uppercase mb-1">Edit Booking</h2>
        <p class="mb-4">Booking for -- <span class="uppercase font-bold">{{$booking->name}}</span></p>
      </header>
  
      <form method="POST" action="/admin/bookings/{{$booking->id}}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-6">
          <label for="tripName" class="inline-block text-lg mb-2">Trip Name</label>
          <input type="text" class="border border-gray-200 rounded p-2 w-full" name="tripName"
            value="{{$booking->trip->tripName}}" />
  
          @error('tripName')
          <p class="text-red-500 text-xs mt-1">{{$message}}</p>
          @enderror
        </div>
  
        <div class="mb-6">
          <label for="minDays" class="inline-block text-lg mb-2">Trip Duration</label>
          <input type="number" class="border border-gray-200 rounded p-2 w-full" name="minDays"
          value="{{$booking->trip->minDays}}" />
  
          @error('minDays')
          <p class="text-red-500 text-xs mt-1">{{$message}}</p>
          @enderror
        </div>
  
        <div class="mb-6">
          <label for="tripIncludes" class="inline-block text-lg mb-2">Trip Includes</label>
          <input type="text" class="border border-gray-200 rounded p-2 w-full" name="tripIncludes"
           value="{{$booking->trip->tripIncludes}}" />
  
          @error('tripIncludes')
          <p class="text-red-500 text-xs mt-1">{{$message}}</p>
          @enderror
        </div>
  
        <div class="mb-6">
          <label for="tripExcludes" class="inline-block text-lg mb-2">
           Trip Excludes
          </label>
          <input type="text" class="border border-gray-200 rounded p-2 w-full" name="tripExcludes" value="{{$booking->trip->tripExcludes}}" />
  
          @error('tripExcludes')
          <p class="text-red-500 text-xs mt-1">{{$message}}</p>
          @enderror
        </div>
  
        <div class="mb-6">
            <label for="soloPrice" class="inline-block text-lg mb-2">
             Solo Price
            </label>
            <input type="number" class="border border-gray-200 rounded p-2 w-full" name="soloPrice" value="{{$booking->trip->soloPrice}}" />
    
            @error('soloPrice')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
          </div>

          <div class="mb-6">
            <label for="country" class="inline-block text-lg mb-2">
             Country
            </label>
            <input type="text" class="border border-gray-200 rounded p-2 w-full" name="country" value="{{$booking->country}}" />
    
            @error('country')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
          </div>
        
          <div class="mb-6">
            <label for="name" class="inline-block text-lg mb-2">
             Client's Name
            </label>
            <input type="text" class="border border-gray-200 rounded p-2 w-full" name="name" value="{{$booking->name}}" />
    
            @error('name')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
          </div>

          <div class="mb-6">
            <label for="phone" class="inline-block text-lg mb-2">
             Client's Phone Number
            </label>
            <input type="number" class="border border-gray-200 rounded p-2 w-full" name="phone" value="{{$booking->phone}}" />
    
            @error('phone')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
          </div>
       
          <div class="mb-6">
            <label for="email" class="inline-block text-lg mb-2">
            Email Address
            </label>
            <input type="email" class="border border-gray-200 rounded p-2 w-full" name="email" value="{{$booking->email}}" />
    
            @error('email')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
          </div>

          <div class="mb-6">
            <label for="date" class="inline-block text-lg mb-2">
            Arrival Dates
            </label>
            <input type="date" class="border border-gray-200 rounded p-2 w-full" name="date" value="{{$booking->date}}" />
    
            @error('date')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
          </div>

          <div class="mb-6">
            <label for="time" class="inline-block text-lg mb-2">
            Arrival Time
            </label>
            <input type="time" class="border border-gray-200 rounded p-2 w-full" name="time" value="{{$booking->time}}" />
    
            @error('time')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
          </div>

          <div class="mb-6">
            <label for="travellerNumber" class="inline-block text-lg mb-2">
            Adult Travellers
            </label>
            <input type="number" class="border border-gray-200 rounded p-2 w-full" name="travellerNumber" value="{{$booking->travellerNumber}}" />
    
            @error('travellerNumber')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
          </div>

          <div class="mb-6">
            <label for="children" class="inline-block text-lg mb-2">
           Children
            </label>
            <input type="number" class="border border-gray-200 rounded p-2 w-full" name="children" value="{{$booking->children}}" />
    
            @error('children')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
          </div>

          <div class="mb-6">
            <label for="bookingStatus" class="inline-block text-lg mb-2">
           Booking Status
            </label>
            <select class="border border-gray-200 rounded p-2 w-full" name="bookingStatus" value="{{$booking->bookingStatus}}">
             
              @if ($booking->bookingStatus == "Pending")     
                <option value="Pending">Pending</option>
                <option value="Confirmed">Confirmed</option>
                <option value="Completed">Completed</option>
                <option value="Canceled">Canceled</option>
                
              @elseif ($booking->bookingStatus == "Confirmed")
                <option value="Confirmed">Confirmed</option>
                <option value="Pending">Pending</option>              
                <option value="Completed">Completed</option> 
                <option value="Canceled">Canceled</option>

              @elseif ($booking->bookingStatus == "Canceled")
                <option value="Canceled">Canceled</option>
                <option value="Confirmed">Confirmed</option>
                <option value="Pending">Pending</option>              
                <option value="Completed">Completed</option>
             
              @else 
                <option value="Completed">Completed</option>
                <option value="Confirmed">Confirmed</option>
                <option value="Pending">Pending</option> 
                <option value="Canceled">Canceled</option>             
              @endunless
            </select>
          
            @error('bookingStatus')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
          </div>

          {{-- Payment Options --}}
          <div class="mb-6">
            <label for="paymentMode" class="inline-block text-lg mb-2">
           Payment Status
            </label>
            <select class="border border-gray-200 rounded p-2 w-full" name="paymentMode" value="{{$booking->paymentMode}}">
             
              @if ($booking->paymentMode == "Cash on Arrival")     
                <option value="Cash on Arrival">Cash on Arrival</option>
                <option value="Card Payment">Card Payment</option>
                  
               @else 
               <option value="Card Payment">Card Payment</option>
               <option value="Cash on Arrival">Cash on Arrival</option>
              @endunless
            </select>
          
            @error('paymentMode')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
          </div>
   
        
        <div class="mb-6">
          <button class="bg-laravel text-white rounded py-2 px-4 hover:bg-black">
            Update Booking
          </button>
  
          <a href="/" class="text-black ml-4"> Back </a>
        </div>
      </form>
    </x-card>
  </x-layout>
  