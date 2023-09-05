<x-layout>
        <div class="ml-[20px]">
      <header class="text-center">
        <h2 class="text-2xl font-bold uppercase mb-1">ADD NEW TRIP</h2>
      </header>
  
      <form class="mr-[100px]" method="POST" action="/admin/trips" enctype="multipart/form-data">
        @csrf

        <div class="flex gap-5 ">
        <div class="mb-6 w-full">
            <label
                for="tripName"
                class="inline-block text-lg mb-2"
                >Trip Name:</label
            >
            <input
                type="text"
                class="border border-gray-200 rounded p-2 w-full"
                placeholder="Enter Trip Name."
                name="tripName" value="{{old('tripName')}}"
            />
            @error('tripName')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6 w-full">
            <label for="location" class="inline-block text-lg mb-2"
                >Location</label
            >
            <input
                type="text"
                class="border border-gray-200 rounded p-2 w-full"
                name="location"
                placeholder="Enter Trip Location"  value="{{old('location')}}"
            />
            @error('location')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    </div>
    
    <div class="flex gap-5">
        <div class="mb-6 w-full">
            <label
                for="rating"
                class="inline-block text-lg mb-2"
                >Trip Rating:</label
            >
            <input
                type="text"
                class="border border-gray-200 rounded p-2 w-full"
                name="rating"
                placeholder="Trip Rating" value="{{old('rating')}}"
            />
            @error('rating')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>

        <div>
            <select name="suitable" id="suitable">
                @foreach($suitables as $suitable)
                <option value="">{{$suitable->suitableName}}</option>
                @endforeach
            </select>
        </div>
    </div>
            {{-- <div class="mb-6 w-full">
                <label
                    for="suitable"
                    class="inline-block text-lg mb-2"
                    >Suitable:</label
                >
                <input
                    type="text"
                    class="border border-gray-200 rounded p-2 w-full"
                    name="suitable"
                    placeholder="Family, Solo, Group, Couple" value="{{old('suitable')}}"
                />
                @error('suitable')
                <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
        </div> --}}

            <div class="flex gap-5">
                <div class="mb-6 w-full">
                    <label
                        for="type"
                        class="inline-block text-lg mb-2"
                        >Trip Type:</label
                    >
                    <input
                        type="text"
                        class="border border-gray-200 rounded p-2 w-full"
                        name="type"
                        placeholder="Safari, Waterfall, Hiking, Cultural, Religious Site" value="{{old('type')}}"
                    />
                    @error('type')
                    <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
    
        <div class="mb-6 w-full">
            <label for="site" class="inline-block text-lg mb-2"
                >Site</label
            >
            <input
                type="text"
                class="border border-gray-200 rounded p-2 w-full"
                placeholder="National Park, Reserve."
                name="site" value="{{old('site')}}"
            />
            @error('site')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    </div>

    <div class="flex gap-5">
    <div class="mb-6 w-full">
        <label for="minDays" class="inline-block text-lg mb-2"
            >Minimum Days</label
        >
        <input
            type="number"
            class="border border-gray-200 rounded p-2 w-full"
            placeholder="Minimum Days of Stay"
            name="minDays" value="{{old('minDays')}}"
        />
        @error('minDays')
        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>
    
    {{-- <div class="flex gap-5"> --}}
        <div class="mb-6 w-full">
            <label
                for="minAge"
                class="inline-block text-lg mb-2"
                >Minimum Age</label
            >
            <input
                type="number"
                class="border border-gray-200 rounded p-2 w-full"
                placeholder="Enter Minimum Age"
                name="minAge" value="{{old('minAge')}}"
            />
            @error('minAge')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    </div>
    
    
    <div class="flex gap-5">
        <div class="mb-6 w-full">
            <label
                for="maxAge"
                class="inline-block text-lg mb-2"
                >Maximum Age</label
            >
            <input
                type="number"
                class="border border-gray-200 rounded p-2 w-full"
                placeholder="Enter Maximum Age"
                name="maxAge" value="{{old('maxAge')}}"
            />
            @error('maxAge')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
        
        <div class="mb-6 w-full">
            <label
                for="minPrice"
                class="inline-block text-lg mb-2"
                >Minimum Price</label
            >
            <input
                type="number"
                class="border border-gray-200 rounded p-2 w-full"
                placeholder="Enter minimum Price"
                name="minPrice" value="{{old('minPrice')}}"
            />
            @error('minPrice')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    </div>
   
    
    <div class="flex gap-5">
        <div class="mb-6 w-full">
            <label
                for="couplePrice"
                class="inline-block text-lg mb-2"
                >Couple's price</label
            >
            <input
                type="number"
                class="border border-gray-200 rounded p-2 w-full"
                placeholder="Enter Couple's Price"
                name="couplePrice" value="{{old('couplePrice')}}"
            />
            @error('couplePrice')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>

        <div class="mb-6 w-full">
            <label
                for="soloPrice"
                class="inline-block text-lg mb-2"
                >Solo Price</label
            >
            <input
                type="number"
                class="border border-gray-200 rounded p-2 w-full"
                placeholder="Enter Solo Price"
                name="soloPrice" value="{{old('soloPrice')}}"
            />
            @error('soloPrice')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    </div>
    
    <div class="flex gap-5">
        <div class="mb-6 w-full">
            <label
                for="species"
                class="inline-block text-lg mb-2"
                >Species in this location (Comma Separated)</label
            >
            <input
                type="text"
                class="border border-gray-200 rounded p-2 w-full"
                placeholder="Enter Species in this location"
                name="species" value="{{old('species')}}"
            />
            @error('species')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6 w-full">
            <label
                for="tripAdvise"
                class="inline-block text-lg mb-2"
                >Trip Advise (Comma Separated)</label>

            <textarea type="text" class="border border-gray-200 rounded p-2 w-full" name="tripAdvise" placeholder="Enter trip advise" value="{{old('tripAdvise')}}">{{old('tripAdvise')}}</textarea>
            @error('tripAdvise')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    </div>
    
        <div class="mb-6 w-full">
            <label
                for="tripIncludes"
                class="inline-block text-lg mb-2"
                >Trip Fee includes (Comma Separated)</label>           
            <textarea type="text" class="border border-gray-200 rounded p-2 w-full" name="tripIncludes" placeholder="Enter Trip Fee includes" value="{{old('tripIncludes')}}">{{old('tripIncludes')}}</textarea>
           @error('tripIncludes')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
      
      
    
        <div class="mb-6 w-full">
            <label
                for="tripExcludes"
                class="inline-block text-lg mb-2"
            >
                Trip Excludes (Comma Separated)
            </label>
            <textarea type="text" class="border border-gray-200 rounded p-2 w-full" name="tripExcludes" placeholder="Enter Trip Fee excludes" value="{{old('tripExcludes')}}">{{old('tripExcludes')}}</textarea>
      
            @error('tripExcludes')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6 w-full">
            <label
                for="shortDescription"
                class="inline-block text-lg mb-2"
            >
                Trip Short Description (Double dot (..) Separated)
            </label>
            <textarea type="text" class="border border-gray-200 rounded p-2 w-full" name="shortDescription" placeholder="Enter Trip Short Description" value="{{old('shortDescription')}}">{{old('shortDescription')}}</textarea>
           @error('shortDescription')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6 w-full">
            <label
                for="tripOverview"
                class="inline-block text-lg mb-2"
            >
                Trip Overview (Double dot (..) Separated)
            </label>
            <textarea type="text" class="border border-gray-200 rounded p-2 w-full" name="tripOverview" placeholder="Enter Trip overview" value="{{old('tripOverview')}}">{{old('tripOverview')}}</textarea>
            @error('tripOverview')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
    
        <div class="mb-6 w-full">
            <label
                for="itinerary"
                class="inline-block text-lg mb-2"
            >
                Trip Itinerary (Comma Separated)
            </label>
            <textarea placeholder="Trip Itinerary" type="text" class="border border-gray-200 rounded p-2 w-full" name="itinerary" value="{{old('itinerary')}}">{{old('itinerary')}}</textarea>
            @error('itinerary')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
            
    
            <div class="mb-6 w-full">
                <label
                    for="description"
                    class="inline-block text-lg mb-2"
                >
                    Trip Description  (Double dot (..) Separated)
                </label>
            <textarea
                class="border border-gray-200 rounded p-2 w-full"
                name="description"
                rows="10"
                placeholder="Enter Trip Description" value="{{old('description')}}"
            >{{old('description')}}</textarea>
          
            
            @error('description')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
           
        </div>
    
        <div class="flex gap-5">
    
        <div class="mb-6">
            <label for="tripImage" class="inline-block text-lg mb-2">
                Trip's Image
            </label>
            <input
                type="file"
                class="border border-gray-200 rounded p-2 w-full"
                name="tripImage"
            />
            @error('tripImage')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="tripImage2" class="inline-block text-lg mb-2">
                Trip's Image
            </label>
            <input
                type="file"
                class="border border-gray-200 rounded p-2 w-full"
                name="tripImage2"
            />
            @error('tripImage2')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="tripImage3" class="inline-block text-lg mb-2">
                Trip's Image
            </label>
            <input
                type="file"
                class="border border-gray-200 rounded p-2 w-full"
                name="tripImage3"
            />
            @error('tripImage3')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
        </div>
    
        <div class="mb-6">
            <label for="trending" class="inline-block text-lg mb-2">
            Trending Trip
            </label>
                <select name="trending"  value="{{old('trending')}}">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>    
            @error('trending')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>   
    
        <div class="mb-6">
            <button
                class="bg-[#1C2434] text-white rounded py-2 px-4 hover:bg-black"
            >Add Trip</button>   
            <a href="/" class="text-black ml-4"> Back </a>
        </div>
    </form>
</div>
    {{-- </x-card> --}}

  </x-layout>
