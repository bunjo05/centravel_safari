<x-layout>
<div class="ml-[20px]">
  <header class="text-center">
    <h2 class="text-2xl font-bold uppercase mb-1">UPDATE SPECIE</h2>
    <p class="mb-4">Edit: {{$specie->specieName}}</p>
  </header>
  
  <form method="POST" action="/admin/species/{{$specie->id}}" enctype="multipart/form-data" class="w-full px-[30px] py-[30px]">
    @csrf
    @method('PUT')
    
    <div class="mb-6">
        <label
            for="animalName"
            class="inline-block text-lg mb-2"
            >Specie Name:</label
        >
        <input
            type="text"
            class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500"
            name="animalName" value="{{$specie->animalName}}"
        />
        @error('animalName')
        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>
  
 
  

  <div class="flex gap-5">
  <div class="mb-6">
    <label for="animalCategory" class="inline-block text-lg mb-2"
        >Specie Category</label
    >
    <input
        type="text"
        class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500"
        name="animalCategory"
        value="{{$specie->animalCategory}}"
    />
    @error('animalCategory')
    <p class="text-red-500 text-xs mt-1">{{$message}}</p>
    @enderror
</div>

  <div class="w-full md:w-1/2 px-3">
    <label class="block tracking-wide text-gray-700 text-lg font-bold mb-2" for="animalSubCategory">
      Specie Sub Category (Comma Separated)
    </label>
    <input value="{{$specie->animalSubCategory}}" 
    class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" type="text" placeholder="Apes, Felines, Canids ...." name="animalSubCategory" value="{{old('animalSubCategory')}}"/>
    @error('animalSubCategory')
    <p class="text-red-500 text-xs mt-1">{{$message}}</p>
    @enderror
  </div>

</div>
  
  
  
    <div class="mb-6">
        <label for="description" class="inline-block text-lg mb-2"
            >Specie Description (Double dot (..) Separated)</label
        >
        <textarea
        class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500"
        name="description"
        rows="10">{{$specie->description}}</textarea>
        @error('description')
        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>
  </div>
  
    <div class="mb-6">
        <label for="specieImage" class="inline-block text-lg mb-2">
            specie's Image
        </label>
        <input
            type="file"
            class="border border-gray-200 rounded p-2 w-full"
            name="animalImage"
        />
        <img class="w-48 mr-6 mb-6"
        src="{{$specie->animalImage ? asset('storage/' . $specie->animalImage) : asset('/images/no-image.png')}}" alt="" />
  
        @error('animalImage')
        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div> 

  
    <div class="mb-6">
        <button
        class="bg-[#1C2434] text-white rounded py-2 px-4 hover:bg-black"
            class="bg-laravel text-white rounded py-2 px-4 hover:bg-black"
        >Update specie</button>   
        <a href="/" class="text-black ml-4"> Back </a>
    </div>

  </form>
  </div>
  </x-layout>
  