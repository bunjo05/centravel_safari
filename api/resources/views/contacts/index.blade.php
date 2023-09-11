<x-layout>
  <div>
    <div class="flex justify-between mr-[100px]">
      <h2 class="text-[30px] font-bold mb-[15px]">Contacts</h2>
</div>
    <div>
        @unless(count($contacts) == 0)

     <div class="px-[10px] py-8 w-full">
        <div class="shadow overflow-hidden rounded border-b border-gray-200">
          <table class="min-w-full bg-white">
            <thead class="bg-gray-800 text-white">
              <tr>
                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">ID</th>
                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Full Names</th>
                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Email</th>
                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Message</td>
                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Status</td>
                <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Action</td>
                 </tr>
            </thead>
            @foreach($contacts as $contact)
          <tbody class="text-gray-700">
            @if ($contact->status == "Read")

            <tr class="bg-[#E5E4E2]">
              <td class=" text-left py-3 px-4">{{$contact->id}}</td>
              <td class="text-left py-3 px-4">{{$contact->names}}</td>
              <td class="text-left py-3 px-4">{{$contact->email}}</td>              
              <td class="text-left py-3 px-4">{{$contact->subject}}</td>
              <td class="text-left py-3 px-4"><span span class="bg-[#008000] rounded-full px-[10px] text-[#fff]">{{$contact->status}}</span></td>
              

              <td class="text-left py-3 px-4">
                <ul class="flex gap-5">
                  <a href="/admin/contacts/{{$contact->id}}">
                    <li>View</li>
                    </a>
                  <form method="POST" action="/admin/contacts/{{$contact->id}}">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-500">Delete</button>
                  </form>
                   
                </ul>
            </td>
            </tr>
            @else
            <tr bg-[#fff]>
              <td class=" text-left py-3 px-4">{{$contact->id}}</td>
              <td class="text-left py-3 px-4">{{$contact->names}}</td>
              <td class="text-left py-3 px-4">{{$contact->email}}</td>
              <td class="text-left py-3 px-4">{{$contact->subject}}</td>
              <td class="text-left py-3 px-4">
                
                  <span class="bg-[#FF0000] rounded-full px-[10px] text-[#fff]">{{$contact->status}}</span>
               
                </td>
              

              <td class="text-left py-3 px-4">
                <ul class="flex gap-5">
                  <a href="/admin/contacts/{{$contact->id}}">
                    <li>View</li>
                    </a>
                  <form method="POST" action="/admin/contacts/{{$contact->id}}">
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
          <p>No Contact Messages found</p>
          @endunless
      
        </div>
      
        <div class="mt-6 p-4">
          {{$contacts->links()}}
        </div>
</x-layout>