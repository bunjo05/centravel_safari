<x-layout>

    
    <form method="POST" action="/admin/region" enctype="multipart/form-data" class="w-full px-[30px] py-[30px]">
        @csrf
    
        <div class="flex flex-wrap -mx-3 mb-6">
            <div class="w-full px-3">
              <label class="block tracking-wide text-gray-700 text-lg font-bold mb-2" for="regionName">
                  Region Name
              </label>
              <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" type="text" name="regionName" value="{{old('regionName')}}" placeholder="Eastern Uganda, Western Uganda ....">
              @error('regionName')
              <p class="text-red-500 text-xs mt-1">{{$message}}</p>
              @enderror
            </div>
          </div>
    
    
       
        <div class="mb-6">
            <button
            class="bg-[#1C2434] text-white rounded py-2 px-4 hover:bg-black"
            >Add Region</button>   
            <a href="/" class="text-black ml-4"> Back </a>
        </div>
       
      </form>
    
    
    </x-layout>