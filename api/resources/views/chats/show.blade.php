<x-layout>
<h2 class="text-[30px] font-bold mb-[15px]">Chat Form {{$chat->id}}</h2>
<table class="w-full">
    <tbody>
        <tr class="border-b-[1px] border-b-[#1C2434]">
            <td class="font-bold">Full Names</td>
            <td>{{$chat->name}}</td>
        </tr>
        <tr class="border-b-[1px] border-b-[#1C2434]">
            <td class="font-bold">Phone</td>
            <td>{{$chat->phone}}</td>
        </tr>
        <tr class="border-b-[1px] border-b-[#1C2434]">
            <td class="font-bold">Country</td>
            <td>{{$chat->country}}</td>
        </tr>
        <tr class="border-b-[1px] border-b-[#1C2434]">
            <td class="font-bold">message</td>
            <td>{{$chat->message}}</td>
        </tr>  
            
    </tbody>
</table>

    <form method="POST" action="/chats/{{$chat->id}}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-6 flex gap-[100px] my-[30px]">
            <label for="status" class="inline-block font-bold mb-2">
            Message Status
            </label>
           
                <select  class="border border-[#1C2434] rounded px-[15px]" name="status"  value="{{old('status')}}">
                    @if ($chat->status == "Read")
                    <option value="Read">Read</option>
                    <option value="Unread">Unread</option>             
                      @else 
                    <option value="Unread">Unread</option>           
                    <option value="Read">Read</option>
                    

                @endunless
            </select> 
            @error('status')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>   
        <div class="mb-6">
            <button class="bg-laravel text-white rounded py-2 px-4 hover:bg-black">
              Update Status
            </button>
          </div>
    </form>

</x-layout>