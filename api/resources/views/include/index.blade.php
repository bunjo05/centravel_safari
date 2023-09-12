<x-layout>
    <div>
        <div class="flex justify-between mr-[100px]">
          <h2 class="text-[30px] font-bold mb-[15px]">Includes</h2>
    
          <div>
          <a href="/admin/include/create">
          <div class="flex align-end bg-[#1C2434] w-[150px] text-[#fff] justify-center text-center py-[5px] rounded-md">
            <button>Add New Includes</button>
          </div>
        </a>
      </div>
    </div>
        @unless(count($includes) == 0)
     
       <!-- component -->
    <div class="px-[10px] py-8 w-full">
      <div class="shadow overflow-hidden rounded border-b border-gray-200">
        <table class="min-w-full bg-white">
          <thead class="bg-gray-800 text-white">
            <tr>
              <th class="text-left py-3 px-4 uppercase font-semibold text-sm">ID</th>
              <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Includes</th>
              <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Action</th>
               </tr>
          </thead>
          @foreach($includes as $include)
        <tbody class="text-gray-700">
          <tr>
            <td class=" text-left py-3 px-4">{{$include->id}}</td>
            <td class="text-left py-3 px-4">  <h2>{{$include->includesName}}</h2>
              <td class="text-left py-3 px-4">
              <ul class="flex gap-5">
                <a href="/admin/includes/{{$include->id}}/edit">
                  <li>Edit</li>
                </a>
                <form method="POST" action="/admin/includes/{{$include->id}}">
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
        <p>No Includes found</p>
        @endunless
    
      </div>
    
      <div class="mt-6 p-4">
        {{$includes->links()}}
      </div>
</x-layout>