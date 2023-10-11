<x-frontLayout>

@section('title')
Destinations || {{config('app.name')}}
@endsection

@section('meta_title')
Cheapest Tour in Uganda :: {{config('app.name')}}
@endsection

@section('meta_description')
Best memorable tour in Uganda.
@endsection
@section('meta_keyword')
Pearl of Africa, Tour in Uganda, Best bird watching, About Uganda
@endsection

<div class="mt-[100px] px-[40px]">
   
        {{-- <form action="" method="GET">
            <div class="flex gap-5 items-center justify-between py-[20px] mb-[15px] rounded-lg px-[10px] border-b-2 ">
        <select class="w-full rounded-md px-[10px] py-[10px] shadow border text-gray-700 leading-tight focus:outline-none focus:shadow-outline" name="suitable" id="suitable">
            <option value="Family">Family</option>
            <option value="Group">Group</option>
            <option value="Couple">Couple</option>
            <option value="Solo">Solo</option>
        </select>
        <select class="w-full rounded-md px-[10px] py-[10px] shadow border text-gray-700 leading-tight focus:outline-none focus:shadow-outline" name="location" id="location">
            <option value="Western Uganda">Western Uganda</option>
            <option value="Eastern Uganda">Eastern Uganda</option>
            <option value="Northern Uganda">Northern Uganda</option>
            <option value="Central Uganda">Central Uganda</option>
        </select>
        <select class="w-full rounded-md px-[10px] py-[10px] shadow border text-gray-700 leading-tight focus:outline-none focus:shadow-outline" name="type" id="type">
            <option value="Safari">Safari</option>
            <option value="Water Sports">Water Sports</option>
            <option value="Hiking">Hiking</option>
            <option value="Cultural">Cultural</option>
            <option value="Religious Site">Religious Site</option>
        </select>
         
        <button class="bg-[#1C776F] hover:bg-[#36BCA1] text-[#fff] py-[10px] px-[10px] rounded-md px-[40px]">Filter</button>
    </div>
    </form> --}}


        @unless(count($trips) == 0)     
       
        <div class="grid grid-auto-fit gap-6 w-full">
            @foreach($trips as $trip)

            <div class=" bg-[#fff] border-[1px] hover:shadow-[#000] hover:shadow-md border-[#814126] pb-[5px] rounded-b-md">
            <img class="h-[150px] w-full object-cover" src="{{$trip->tripImage ? asset('storage/' . $trip->tripImage) : asset('/images/no-image.png')}}" alt="">
            
            <div class="flex flex-col gap-[5px] px-[10px]">
            <a href="/trips/{{$trip->slug}}">
            <h2 class="text-[18px] py-[10px] text-[#1C776F] hover:font-bold">
                {{$trip->tripName}}
            </h2>
             </a>
            <div class="flex items-center gap-2">
                <i><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 384 512"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg></i>
                <p>{{$trip->location}}</p>
            </div>
            <div class="flex justify-between">
                <div class="flex items-center gap-[1px]">
                    <p class="text-[25px] font-bold">$ {{$trip->minPrice}}</p>
                    <p>/ {{$trip->minDays}} nights</p>
                </div>
                <button class="bg-[#1C776F] hover:bg-[#36BCA1] text-[#fff] px-[10px] rounded-md">View Details</button>
            </div>
        </div>
           </div>
            
           @endforeach
        </div>
 
            
        
        </div>
    
        @else
        <p>No trips found</p>
        @endunless
    
      
    
      {{-- <div class="mt-6 p-4">
        {{$trips->links()}}
      </div> --}}
</div>
</x-frontLayout>