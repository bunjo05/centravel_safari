<x-layout>
    <div class="ml-[20px]">
  <header class="text-center">
    <h2 class="text-2xl font-bold uppercase mb-1">ADD NEW TRIP INCLUDE</h2>
  </header>

  <form class="mr-[100px]" method="POST" action="/admin/include" enctype="multipart/form-data">
    @csrf

    <div class="flex flex-col gap-5 ">
    <div class="mb-6 w-full">
        <label
            for="includesName"
            class="inline-block text-lg mb-2"
            >Trip Includes:</label
        >
        <input
            type="text"
            class="border border-gray-200 rounded p-2 w-full"
            placeholder="Enter Trip Includes."
            name="includesName" value="{{old('includesName')}}"
        />
        @error('includesName')
        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>

   
    <div class="mb-6">
        <button
            class="bg-[#1C2434] text-white rounded py-2 px-4 hover:bg-black"
        >Add Trip Includes</button>   
        <a href="/admin/dashboard" class="text-black ml-4"> Back </a>
    </div>
</form>
</div>
{{-- </x-card> --}}

</x-layout>
