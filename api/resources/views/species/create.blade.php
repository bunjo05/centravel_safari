<x-layout>

    
<form method="POST" action="/admin/species" enctype="multipart/form-data" class="w-full px-[30px] py-[30px]">
    @csrf

    <div class="flex flex-wrap -mx-3 mb-6">
        <div class="w-full px-3">
          <label class="block tracking-wide text-gray-700 text-lg font-bold mb-2" for="animalName">
              Specie Name
          </label>
          <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" type="text" name="animalName" value="{{old('animalName')}}" placeholder="Elephant, Giraffe ....">
          @error('animalName')
          <p class="text-red-500 text-xs mt-1">{{$message}}</p>
          @enderror
        </div>
      </div>


    <div class="flex flex-wrap -mx-3 mb-6">

        <div class="w-full md:w-1/2 px-3">
            <label class="block tracking-wide text-gray-700 text-lg font-bold mb-2" for="animalCategory">
              Specie Category (Comma Separated)
            </label>
            <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" type="text" placeholder="Carnivore, Primates, Herbivores ...." name="animalCategory" value="{{old('animalCategory')}}"/>
            @error('animalCategory')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
          </div>

          <div class="w-full md:w-1/2 px-3">
          <label class="block tracking-wide text-gray-700 text-lg font-bold mb-2" for="animalSubCategory">
            Specie Sub Category (Comma Separated)
          </label>
          <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" type="text" placeholder="Apes, Felines, Canids ...." name="animalSubCategory" value="{{old('animalSubCategory')}}"/>
          @error('animalSubCategory')
          <p class="text-red-500 text-xs mt-1">{{$message}}</p>
          @enderror
        </div>
    </div>

    <div class="w-full">
        <label class="block tracking-wide text-gray-700 text-lg font-bold mb-2" for="animalSubCategory">
            Specie Description (Double dot (..) Separated)
          </label>
        <textarea
        class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500"
        name="description"
        rows="10"
        placeholder="Enter Specie Description" value="{{old('description')}}"
    >{{old('description')}}</textarea>
    @error('description')
        <p class="text-red-500 text-xs mt-1">{{$message}}</p>  
        @enderror
    </div>
        

    <div class="mb-6">
        <label for="animalImage" class="inline-block text-lg mb-2">
            Specie's Image
        </label>
        <input
            type="file"
            class="border border-gray-200 rounded p-2 w-full"
            name="animalImage"
        />
        @error('animalImage')
        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>

    <div class="mb-6">
        <button
        class="bg-[#1C2434] text-white rounded py-2 px-4 hover:bg-black"
        >Add Specie</button>   
        <a href="/" class="text-black ml-4"> Back </a>
    </div>
   
  </form>


</x-layout>