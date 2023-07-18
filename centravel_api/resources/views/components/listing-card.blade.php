@props(['user'])

<x-card>
  {{-- <div class="flex">
    <img class="hidden w-48 mr-6 md:block"
      src="{{$user->logo ? asset('storage/' . $user->logo) : asset('/images/no-image.png')}}" alt="" />
    <div> --}}
      <h3 class="text-2xl">
        <a href="/users/{{$user->id}}">{{$user->name}}</a>
      </h3>
      <div class="text-xl font-bold mb-4">{{$user->email}}</div>
      {{-- <x-user-tags :tagsCsv="$user->tags" /> --}}
      <div class="text-lg mt-4">
        <i class="fa-solid fa-location-dot"></i> {{$user->id}}
      </div>
    </div>
  </div>
</x-card>