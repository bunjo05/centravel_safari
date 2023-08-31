<x-layout>
  <div class="ml-[20px]">
<header class="text-center">
  <h2 class="text-2xl font-bold uppercase mb-1">UPDATE TRIP</h2>
  <p class="mb-4">Edit: {{$trip->tripName}}</p>
</header>

<form method="POST" action="/trips/{{$trip->id}}" enctype="multipart/form-data">
  @csrf
  @method('PUT')
  <div class="flex gap-5">
  <div class="mb-6">
      <label
          for="tripName"
          class="inline-block text-lg mb-2"
          >Trip Name:</label
      >
      <input
          type="text"
          class="border border-gray-200 rounded p-2 w-full"
          name="tripName" value="{{$trip->tripName}}"
      />
      @error('tripName')
      <p class="text-red-500 text-xs mt-1">{{$message}}</p>
      @enderror
  </div>

  <div class="mb-6">
      <label for="location" class="inline-block text-lg mb-2"
          >Location</label
      >
      <input
          type="text"
          class="border border-gray-200 rounded p-2 w-full"
          name="location"
          value="{{$trip->location}}"
      />
      @error('location')
      <p class="text-red-500 text-xs mt-1">{{$message}}</p>
      @enderror
  </div>
</div>

<div class="flex gap-5">
  <div class="mb-6">
      <label
          for="rating"
          class="inline-block text-lg mb-2"
          >Trip Rating:</label
      >
      <input
          type="text"
          class="border border-gray-200 rounded p-2 w-full"
          name="rating"
          value="{{$trip->rating}}"
      />
      @error('rating')
      <p class="text-red-500 text-xs mt-1">{{$message}}</p>
      @enderror
  </div>

  <div class="mb-6">
      <label for="site" class="inline-block text-lg mb-2"
          >Site</label
      >
      <input
          type="text"
          class="border border-gray-200 rounded p-2 w-full"
          name="site" value="{{$trip->site}}"
      />
      @error('site')
      <p class="text-red-500 text-xs mt-1">{{$message}}</p>
      @enderror
  </div>
</div>

<div class="flex gap-5">
<div class="mb-6">
    <label for="suitable" class="inline-block text-lg mb-2"
        >Suitable</label
    >
    <input
        type="text"
        class="border border-gray-200 rounded p-2 w-full"
        name="suitable" value="{{$trip->suitable}}"
    />
    @error('suitable')
    <p class="text-red-500 text-xs mt-1">{{$message}}</p>
    @enderror
</div>

<div class="mb-6">
    <label for="type" class="inline-block text-lg mb-2"
        >Trip Type:</label
    >
    <input
        type="text"
        class="border border-gray-200 rounded p-2 w-full"
        name="type" value="{{$trip->type}}"
    />
    @error('type')
    <p class="text-red-500 text-xs mt-1">{{$message}}</p>
    @enderror
</div>
</div>

<div class="flex gap-5">
  <div class="mb-6">
      <label
          for="minAge"
          class="inline-block text-lg mb-2"
          >Minimum Age</label
      >
      <input
          type="number"
          class="border border-gray-200 rounded p-2 w-full"
          name="minAge" value="{{$trip->minAge}}"
      />
      @error('minAge')
      <p class="text-red-500 text-xs mt-1">{{$message}}</p>
      @enderror
  </div>



  <div class="mb-6">
      <label
          for="maxAge"
          class="inline-block text-lg mb-2"
          >Maximum Age</label
      >
      <input
          type="number"
          class="border border-gray-200 rounded p-2 w-full"
          name="maxAge" value="{{$trip->maxAge}}"
      />
      @error('maxAge')
      <p class="text-red-500 text-xs mt-1">{{$message}}</p>
      @enderror
  </div>
</div>
  
  <div class="flex gap-5">
  <div class="mb-6">
      <label
          for="minPrice"
          class="inline-block text-lg mb-2"
          >Minimum Price</label
      >
      <input
          type="number"
          class="border border-gray-200 rounded p-2 w-full"
          name="minPrice" value="{{$trip->minPrice}}"
      />
      @error('minPrice')
      <p class="text-red-500 text-xs mt-1">{{$message}}</p>
      @enderror
  </div>

  <div class="mb-6">
      <label
          for="couplePrice"
          class="inline-block text-lg mb-2"
          >Couple's price</label
      >
      <input
          type="number"
          class="border border-gray-200 rounded p-2 w-full"
          name="couplePrice" value="{{$trip->couplePrice}}"
      />
      @error('couplePrice')
      <p class="text-red-500 text-xs mt-1">{{$message}}</p>
      @enderror
  </div>
</div>

<div class="flex gap-5">
  <div class="mb-6">
      <label
          for="soloPrice"
          class="inline-block text-lg mb-2"
          >Solo Price</label
      >
      <input
          type="number"
          class="border border-gray-200 rounded p-2 w-full"
          name="soloPrice" value="{{$trip->soloPrice}}"
      />
      @error('soloPrice')
      <p class="text-red-500 text-xs mt-1">{{$message}}</p>
      @enderror
  </div>

  <div class="mb-6">
      <label
          for="species"
          class="inline-block text-lg mb-2"
          >Species in this location</label
      >
      <input
          type="text"
          class="border border-gray-200 rounded p-2 w-full"
          name="species" value="{{$trip->species}}"
      />
      @error('species')
      <p class="text-red-500 text-xs mt-1">{{$message}}</p>
      @enderror
  </div>
</div>

  <div class="mb-6">
      <label
          for="tripAdvise"
          class="inline-block text-lg mb-2"
          >Trip Advise</label
      >
 
      <textarea type="text" class="border border-gray-200 rounded p-2 w-full" name="tripAdvise" value="{{$trip->tripAdvise}}">{{$trip->tripAdvise}}</textarea>

    
      @error('tripAdvise')
      <p class="text-red-500 text-xs mt-1">{{$message}}</p>
      @enderror
  </div>

  <div class="mb-6">
      <label
          for="tripIncludes"
          class="inline-block text-lg mb-2"
          >Trip Fee includes</label
      >
     
      <textarea type="text" class="border border-gray-200 rounded p-2 w-full" name="tripIncludes" value="{{$trip->tripIncludes}}">{{$trip->tripIncludes}}</textarea>

      @error('tripIncludes')
      <p class="text-red-500 text-xs mt-1">{{$message}}</p>
      @enderror
  </div>


  <div class="mb-6">
      <label
          for="tripExcludes"
          class="inline-block text-lg mb-2"
      >
          Trip Excludes
      </label>
      <textarea type="text" class="border border-gray-200 rounded p-2 w-full" name="tripExcludes" value="{{$trip->tripExcludes}}">{{$trip->tripExcludes}}</textarea>

      @error('tripExcludes')
      <p class="text-red-500 text-xs mt-1">{{$message}}</p>
      @enderror
  </div>

  <div class="mb-6">
      <label
          for="shortDescription"
          class="inline-block text-lg mb-2"
      >
          Trip Short Description
      </label>
      <textarea type="text" class="border border-gray-200 rounded p-2 w-full" name="shortDescription" value="{{$trip->shortDescription}}">{{$trip->shortDescription}}</textarea>
     @error('shortDescription')
      <p class="text-red-500 text-xs mt-1">{{$message}}</p>
      @enderror
  </div>

  <div class="mb-6">
      <label
          for="tripOverview"
          class="inline-block text-lg mb-2"
      >
          Trip Overview
      </label>
      <textarea type="text" class="border border-gray-200 rounded p-2 w-full" name="tripOverview" value="{{$trip->tripOverview}}">{{$trip->tripOverview}}</textarea>
      @error('tripOverview')
      <p class="text-red-500 text-xs mt-1">{{$message}}</p>
      @enderror
  </div>

  <div class="mb-6">
      <label
          for="itinerary"
          class="inline-block text-lg mb-2"
      >
          Trip Itinerary
      </label>
      <textarea type="text" class="border border-gray-200 rounded p-2 w-full" name="itinerary" value="{{$trip->itinerary}}">{{$trip->itinerary}}</textarea>
      @error('itinerary')
      <p class="text-red-500 text-xs mt-1">{{$message}}</p>
      @enderror
  </div>
      

      <div class="mb-6">
          <label
              for="description"
              class="inline-block text-lg mb-2"
          >
              Trip Description
          </label>
      <textarea
          class="border border-gray-200 rounded p-2 w-full"
          name="description"
          rows="10"
          value="{{$trip->description}}"
      >{{$trip->description}}</textarea>
      @error('description')
      <p class="text-red-500 text-xs mt-1">{{$message}}</p>
      @enderror
     
  </div>



  <div class="mb-6">
      <label for="tripImage" class="inline-block text-lg mb-2">
          Trip's Image
      </label>
      <input
          type="file"
          class="border border-gray-200 rounded p-2 w-full"
          name="tripImage"
      />
      <img class="w-48 mr-6 mb-6"
      src="{{$trip->tripImage ? asset('storage/' . $trip->tripImage) : asset('/images/no-image.png')}}" alt="" />

      @error('tripImage')
      <p class="text-red-500 text-xs mt-1">{{$message}}</p>
      @enderror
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
          class="bg-laravel text-white rounded py-2 px-4 hover:bg-black"
      >Update Trip</button>   
      <a href="/" class="text-black ml-4"> Back </a>
  </div>
</form>
</div>
</x-layout>
