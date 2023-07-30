<x-layout>
    <h2 class="text-[30px] font-bold mb-[15px]">Chat Forms</h2>
    <div>
        @unless(count($chats) == 0)

     <div class="px-[10px] py-8 w-full">
        <div class="shadow overflow-hidden rounded border-b border-gray-200">
          <table class="min-w-full bg-white">
            <thead class="bg-gray-800 text-white">
              <tr>
                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">ID</th>
                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Full Names</th>
                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Country</th>
                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Message</td>
                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Action</td>
                 </tr>
            </thead>
            @foreach($chats as $chat)
          <tbody class="text-gray-700">
            @if ($chat->status == "Read")

            <tr class="bg-[#F5F5F5]">
                <td class=" text-left py-3 px-4">{{$chat->id}}</td>
                <td class="text-left py-3 px-4">{{$chat->name}}</td>
                <td class="text-left py-3 px-4">{{$chat->country}}</td>
                <td class="text-left py-3 px-4">{{$chat->message}}</td>
                

              <td class="text-left py-3 px-4">
                <ul class="flex gap-5">
                  <a href="/chats/{{$chat->id}}">
                    <li>View</li>
                    </a>
                  <form method="POST" action="/chats/{{$chat->id}}">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-500">Delete</button>
                  </form>
                   
                </ul>
            </td>
            </tr>
            @else
            <tr class="">
              <td class=" text-left py-3 px-4">{{$chat->id}}</td>
              <td class="text-left py-3 px-4">{{$chat->name}}</td>
              <td class="text-left py-3 px-4">{{$chat->country}}</td>
              <td class="text-left py-3 px-4">{{$chat->message}}</td>
                

              <td class="text-left py-3 px-4">
                <ul class="flex gap-5">
                  <a href="/chats/{{$chat->id}}">
                    <li>View</li>
                    </a>
                  <form method="POST" action="/chats/{{$chat->id}}">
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
          <p>No Chat Messages found</p>
          @endunless
      
        </div>
      
        <div class="mt-6 p-4">
          {{$chats->links()}}
        </div>
</x-layout>