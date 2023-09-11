<x-layout>
   
  
      <form method="POST" action="/admin/regions/{{$region->id}}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-6">
          <label for="regionName" class="inline-block text-lg mb-2">Region Name</label>
          <input type="text" class="border border-gray-200 rounded p-2 w-full" name="regionName"
            value="{{$region->regionName}}" />
  
          @error('regionName')
          <p class="text-red-500 text-xs mt-1">{{$message}}</p>
          @enderror
        </div>
  
              <div class="mb-6">
          <button class="bg-[#1C2434] text-white rounded py-2 px-4 hover:bg-black">
            Update Region
          </button>
  
          <a href="/admin/regions" class="text-black ml-4"> Back </a>
        </div>
      </form>

  </x-layout>
  