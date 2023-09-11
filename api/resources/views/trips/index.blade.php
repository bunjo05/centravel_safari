<x-layout>
  <div>
    <div class="flex justify-between mr-[100px]">
      <h2 class="text-[30px] font-bold mb-[15px]">Trips</h2>

      <div>
      <a href="/admin/trips/create">
      <div class="flex align-end bg-[#1C2434] w-[150px] text-[#fff] justify-center text-center py-[5px] rounded-md">
        <button>Add New Trip</button>
      </div>
    </a>
  </div>
</div>
    @unless(count($trips) == 0)
 
   <!-- component -->
<div class="px-[10px] py-8 w-full">
  <div class="shadow overflow-hidden rounded border-b border-gray-200">
    <table class="min-w-full bg-white">
      <thead class="bg-gray-800 text-white">
        <tr>
          <th class="text-left py-3 px-4 uppercase font-semibold text-sm">ID</th>
          <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Trip Image</th>
          <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Trip Details</th>
          <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Trip Type</td>
          <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Trip Location</td>
          <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Action</td>
        </tr>
      </thead>
      @foreach($trips as $trip)
    <tbody class="text-gray-700">
      <tr>
        <td class=" text-left py-3 px-4">{{$trip->id}}</td>
        <td class="text-left py-3 px-4"><img class="w-[100px] rounded-md mr-6 mb-6" src="{{$trip->tripImage ? asset('storage/' . $trip->tripImage) : asset('/images/no-image.png')}}" alt="" /></td>
        <td class="text-left py-3 px-4">  <h2>{{$trip->tripName}}</h2>
          <p>{{$trip->shortDescription}}</p></td>
        <td class="text-left py-3 px-4">{{$trip->site}}</td>
        <td class="text-left py-3 px-4">{{$trip->location}}</td>
        <td class="text-left py-3 px-4">
          <ul class="flex gap-5">
            <a href="/admin/trips/{{$trip->id}}/edit">
              <li>Edit</li>
            </a>
            <form method="POST" action="/admin/trips/{{$trip->id}}">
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
    <p>No trips found</p>
    @endunless

  </div>

  <div class="mt-6 p-4">
    {{$trips->links()}}
  </div>
</x-layout>