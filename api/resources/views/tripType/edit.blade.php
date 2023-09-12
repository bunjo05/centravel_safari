<x-layout>
    <div class="ml-[20px]">

        <div class="">
            <h2 class="text-[30px] font-bold mb-[15px]">Trip Types</h2>
      
            <div>
  
  <form method="POST" action="/trip-type/{{$tripType->id}}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-6">
        <label
            for="typeName"
            class="inline-block text-lg mb-2"
            >Type Name:</label
        >
        <input
            type="text"
            class="border border-gray-200 rounded p-2 w-full"
            name="typeName" value="{{$tripType->typeName}}"
        />
        @error('typeName')
        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>
  
      <div class="mb-6">
        <button
        class="bg-[#1C2434] text-white rounded py-2 px-4 hover:bg-black"
        >Update Trip Type</button>   
        <a href="/admin/trip-type" class="text-black ml-4"> Back </a>
    </div>
  </form>
  </div>
  </x-layout>
  