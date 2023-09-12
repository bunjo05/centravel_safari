<x-layout>
    <div>
        <div class="flex justify-between mr-[100px]">
          <h2 class="text-[30px] font-bold mb-[15px]">Regions</h2>
    
          <div>
          <a href="/admin/regions/create">
          <div class="flex align-end bg-[#1C2434] w-[150px] text-[#fff] justify-center text-center py-[5px] rounded-md">
            <button>Add New Regions</button>
          </div>
        </a>
      </div>
    </div>
        @unless(count($regions) == 0)
     
       <!-- component -->
    <div class="px-[10px] py-8 w-full">
      <div class="shadow overflow-hidden rounded border-b border-gray-200">
        <table class="min-w-full bg-white">
          <thead class="bg-gray-800 text-white">
            <tr>
              <th class="text-left py-3 px-4 uppercase font-semibold text-sm">ID</th>
              <th class="text-left py-3 px-4 uppercase font-semibold text-sm">triptypes</th>
              <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Action</th>
               </tr>
          </thead>
          @foreach($regions as $region)
        <tbody class="text-gray-700">
          <tr>
            <td class=" text-left py-3 px-4">{{$region->id}}</td>
            <td class="text-left py-3 px-4">  <h2>{{$region->regionName}}</h2>
              <td class="text-left py-3 px-4">
              <ul class="flex gap-5">
                <a href="/admin/regions/{{$region->id}}/edit">
                  <li>Edit</li>
                </a>
                <form method="POST" action="/admin/regions/{{$region->id}}">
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
        <p>No triptypes found</p>
        @endunless
    
      </div>
    
      <div class="mt-6 p-4">
        {{$regions->links()}}
      </div>
</x-layout>