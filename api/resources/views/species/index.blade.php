<x-layout>
  <div>
    <div class="flex justify-between mr-[100px]">
      <h2 class="text-[30px] font-bold mb-[15px]">Species </h2>

      <div>
      <a href="/admin/species/create">
        <div class="flex align-end bg-[#1C2434] w-[150px] text-[#fff] justify-center text-center py-[5px] rounded-md">
        <button>Add Specie</button>
      </div>
    </a>
  </div>
</div>

      @unless(count($species) == 0)
      <div class="px-[10px] py-8 w-full">
        <div class="shadow overflow-hidden rounded border-b border-gray-200">
          <table class="min-w-full bg-white">
            <thead class="bg-gray-800 text-white">
              <tr>
                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">ID</th>
                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Specie Image</th>
                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Animal</th>
                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Category</td>
                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Sub Category</td>
                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Description</td>
                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Action</td>
              </tr>
            </thead>
            @foreach($species as $specie)
          <tbody class="text-gray-700">
            <tr>
              <td class=" text-left py-3 px-4">{{$specie->id}}</td>
              <td class="text-left py-3 px-4"><img class="w-[100px] rounded-md mr-6 mb-6" src="{{$specie->animalImage ? asset('storage/' . $specie->animalImage) : asset('/images/no-image.png')}}" alt="" /></td>
              <td class="text-left py-3 px-4">{{$specie->animalName}}</td>
              <td class="text-left py-3 px-4">{{$specie->animalCategory}}</td>
              <td class="text-left py-3 px-4">{{$specie->animalSubCategory}}</td>
              <td class="text-left py-3 px-4">
                @if(strlen($specie->description) < 100)
                {{$specie->description}}</td>
                @else
                <h2>Description is too long long to be displayed here.</h2>
                @endunless


              <td class="text-left py-3 px-4">
                <ul class="flex gap-5">
                  <a href="/admin/species/{{$specie->id}}/edit">
                    <li>Edit</li>
                  </a>
                  <form method="POST" action="/admin/species/{{$specie->id}}">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-500">Delete</button>
                  </form>
                   
                </ul>
            </td>
            </tr>
           
          </tbody>
          @endforeach
          </table>
        </div>
      </div>
      
      
          @else
          <p>No Species found</p>
          @endunless
      
        </div>
      
        <div class="mt-6 p-4">
          {{$species->links()}}
        </div>
</x-layout>