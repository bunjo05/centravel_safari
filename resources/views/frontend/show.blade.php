<x-frontLayout>

@section('title')
{{$trip->tripName}} || {{config('app.name')}}
@endsection

@section('meta_title')
What to know about {{$trip->tripName}} :: {{config('app.name')}}
@endsection

@section('meta_description')
Best memorable tour in Uganda.
@endsection
@section('meta_keyword')
Pearl of Africa, Tour in Uganda, Best bird watching, About Uganda, {{$trip->tripName}}
@endsection
    
        <section class="mt-[100px]  px-[40px]">
            <div class="grid grid-auto-fit gap-2">
                <img class="h-[300px] w-full object-cover" src="{{$trip->tripImage ? asset('storage/' . $trip->tripImage) : asset('/images/no-image.png')}}" alt="">
                <div class="flex flex-col gap-2">
                    <img class="md:h-[200px] h-[150px] w-full object-cover" src="{{$trip->tripImage2 ? asset('storage/' . $trip->tripImage2) : asset('/images/no-image.png')}}" alt="">
                    <img class="md:h-[200px] h-[150px] w-full object-cover" src="{{$trip->tripImage3 ? asset('storage/' . $trip->tripImage3) : asset('/images/no-image.png')}}" alt="">
                </div>
            </div>
        <section class="md:flex gap-5 mt-[20px]">
            <div class="flex flex-col gap-5 bg-[#fff] py-[20px] px-[20px] rounded-lg shadow-lg shadow-[#1c776f]">
                <div class="flex flex-col gap-2">
                <div class="flex justify-between">
                <h2 class="text-[40px] font-bold">{{$trip->tripName}}</h2>
                <div class="flex gap-2 items-center">
                    <p class="italic text-[15px]">From</p>
                    <p class="text-[30px] font-bold text-[#1C776F]">${{$trip->soloPrice}}</p>
                </div>
                </div>
                    <div class="flex gap-[10px] items-center text-[#1C776F]">
                        <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 384 512"><style>svg{fill:#1c776f}</style><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>
                        <p>{{$trip->location}}</p>
                    </div>
                </div>
            
    
            <div class="flex justify-between">
                <div class="flex items-center gap-[10px]">
                    <svg class="text-[30px]" xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 448 512"><style>svg{fill:#1c776f}</style><path d="M0 80V229.5c0 17 6.7 33.3 18.7 45.3l176 176c25 25 65.5 25 90.5 0L418.7 317.3c25-25 25-65.5 0-90.5l-176-176c-12-12-28.3-18.7-45.3-18.7H48C21.5 32 0 53.5 0 80zm112 32a32 32 0 1 1 0 64 32 32 0 1 1 0-64z"/></svg>
                    <div>
                    <h3 class="text-[18px] font-bold">Type</h3>
                    <h3>{{$trip->site}}</h3>
                    </div>
                </div>
            
    
            <div class="flex items-center gap-[10px]">
                <svg class="text-[30px]" xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512"><style>svg{fill:#1c776f}</style><path d="M256 0a256 256 0 1 1 0 512A256 256 0 1 1 256 0zM232 120V256c0 8 4 15.5 10.7 20l96 64c11 7.4 25.9 4.4 33.3-6.7s4.4-25.9-6.7-33.3L280 243.2V120c0-13.3-10.7-24-24-24s-24 10.7-24 24z"/></svg>
                <div>
                <h3 class="text-[18px] font-bold">Duration</h3>
                <h3>{{$trip->minDays}} Days</h3>
                </div>
            </div>
    
            <div class="flex items-center gap-[10px]">
                <svg class="text-[30px]" xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 448 512"><style>svg{fill:#1c776f}</style><path d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512H418.3c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304H178.3z"/></svg>
                <div>
                <h3 class="text-[18px] font-bold">Minimum Age</h3>
                <h3>{{$trip->minAge}} years</h3>
                </div>
            </div>
    
        </div>
    
        <div>
            <h2 class="text-[20px] font-bold">Description</h2>
            <x-descriptionListing :descriptionCsv="$trip->description"/> 
        </div>
    
        <div class="flex justify-evenly">
            <div>
                <h2 class="text-[20px] font-bold">Includes</h2>
                <x-includesListing :tripIncludesCsv="$trip->tripIncludes"/>
            </div>
            <div>
                <h2 class="text-[20px] font-bold">Excludes</h2> 
                <x-excludesListing :tripExcludesCsv="$trip->tripExcludes"/>
            </div>
        </div>  
    
            <div>
                <h2 class="text-[20px] font-bold">Itinerary</h2>
                <x-itineraryListing :itineraryCsv="$trip->itinerary"/>
            </div>
            
              <div>
                <h2 class="text-[20px] font-bold">Species</h2> 
                <x-speciesLayout :speciesCsv="$trip->species"/>
            </div>
           
            <div>
                <h2 class="text-[20px] font-bold">Trip Advise</h2>
                <x-tripAdviseListing :tripAdviseCsv="$trip->tripAdvise"/>
            </div>
    </div>
    
        <div class="bg-[#fff] w-full py-[20px] px-[20px] rounded-lg shadow-lg shadow-[#1c776f]  border-l-[2px] border-l-[#1C776F]">
           <div class="flex justify-center gap-2 text-[#1C776F] w-full px-[20px] py-[5px] rounded-lg">
            <h2 class="text-[20px] font-bold text-center uppercase">Booking Now</h2>
           </div>
           <hr/>
        
        <form method="POST" action="{{url('booking', $trip->id)}}" enctype="multipart/form-data">
            
            @csrf
    
        <div class="flex flex-col gap-5 mt-[20px]">   
        
            <div class="w-full">
                <label class="tracking-wide text-gray-700 mb-2" for="name">
                  Full Names:
                </label>
                <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" name="name" value="{{old('name')}}" type="text" placeholder="Full Names"/>
              </div>
    
              <div class="w-full">
                <label class="tracking-wide text-gray-700 mb-2" for="country">
                  Country:
                </label>
                <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" name="country" value="{{old('country')}}" type="text" placeholder="Country"/>
              </div>
    
            <div class="w-full">
           <label class="tracking-wide text-gray-700 mb-2" for="phone">Phone Number:</label>
           <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" name="phone" value="{{old('phone')}}" type="tel" placeholder="Enter Phone Number"/>
            </div>
    
            <div class="w-full">
                <label class="tracking-wide text-gray-700 mb-2" for="email">Email:</label>
                <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" name="email" value="{{old('email')}}" type="email" placeholder="Enter Email Address"/>
            </div>
    
            <div class="w-full">
                <label class="tracking-wide text-gray-700 mb-2" for="date">Travel Date:</label>
                <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" name="date" value="{{old('date')}}" type="date"/>
            </div>    
    
            <div class="w-full">
                <label class="tracking-wide text-gray-700 mb-2" for="time">Travel Time:</label>
                <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" name="time" value="{{old('time')}}" type="time"/>
            </div>    
    
            <div class="w-full">
                <label class="tracking-wide text-gray-700 mb-2" for="travellerNumber">Number of Adult Travellers:</label>
                <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" name="travellerNumber" value="1" min="1" type="number" placeholder="Enter Phone Number"/>
            </div>      
    
            <div class="w-full">
                <label class="tracking-wide text-gray-700 mb-2" for="children">Number of Children:</label>
                <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" name="children" min="0" value="0" type="number" placeholder="Enter Number of Children"/>
            </div>
    
            <button class="w-full bg-[#1C776F] text-[#fff] text-[20px] hover:font-bold rounded-md py-[5px]">Book Now</button>
    
           {{-- <button class="w-full bg-[#1C776F] text-[#fff] text-[20px] hover:font-bold rounded-md py-[5px]">Book 
            @if({{$travellerNumber >= 0}}) <h2>Continue Booking</h2> 
            @else
            <h2>You can't book with us</h2> 
            @endunless
        </button> --}}
    
            {{-- <input type="button" name="active" value="{{$children > 0 }}"> --}}
            </div>
        </form>
        </div>
    
    
    
        </section>
    
       </section>
    </x-frontLayout>