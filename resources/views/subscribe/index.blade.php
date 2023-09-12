<x-layout>
    <div>
      <div class="flex justify-between mr-[100px]">
        <h2 class="text-[30px] font-bold mb-[15px]">Subscribe</h2>
  </div>
      <div>
          @unless(count($subscribes) == 0)
  
       <div class="px-[10px] py-8 w-full">
          <div class="shadow overflow-hidden rounded border-b border-gray-200">
            <table class="min-w-full bg-white">
              <thead class="bg-gray-800 text-white">
                <tr class="w-full">
                  <th class="text-left py-3 px-4 uppercase font-semibold text-sm">ID</th>
                  <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Email</th>
                  <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Action</td>
                </tr>
              </thead>
              @foreach($subscribes as $subscribe)
            <tbody class="text-gray-700">
              @if ($subscribe->status == "Read")
  
              <tr class="bg-[#E5E4E2]">
                <td class=" text-left py-3 px-4">{{$subscribe->id}}</td>
                <td class="text-left py-3 px-4">{{$subscribe->email}}</td>  
                <td class="text-left py-3 px-4">
                  <ul class="flex gap-5">
                    <a href="/subscribes/{{$subscribe->id}}">
                      <li>View</li>
                      </a>
                    <form method="POST" action="/subscribes/{{$subscribe->id}}">
                      @csrf
                      @method('DELETE')
                      <button class="text-red-500">Delete</button>
                    </form>
                     
                  </ul>
              </td>
              </tr>
              @else
              <tr bg-[#fff]>
                <td class=" text-left py-3 px-4">{{$subscribe->id}}</td>
                <td class="text-left py-3 px-4">{{$subscribe->email}}</td>
                
                
  
                <td class="text-left py-3 px-4">
                  <ul class="flex gap-5">
                    {{-- <a href="/admin/subscribes/{{$subscribe->id}}">
                      <li>View</li>
                      </a> --}}
                    <form method="POST" action="/admin/subscribe/{{$subscribe->id}}">
                      @csrf
                      @method('DELETE')
                      <button class="text-red-500">Delete</button>
                    </form>
                     
                  </ul>
              </td>
              </tr>
  
              @endunless
            </tbody>
            @endforeach
            </table>
          </div>
        </div>
        
        
            @else
            <p>No subscribe Messages found</p>
            @endunless
        
          </div>
        
          <div class="mt-6 p-4">
            {{$subscribes->links()}}
          </div>
  </x-layout>