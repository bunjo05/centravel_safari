<x-layout>

  <div>

    @unless(count($users) == 0)
    <div class="flex align-end bg-laravel w-[150px] text-[#fff] justify-center text-center py-[5px] rounded-md">
      <a href="/add-admin">
      <button>Add New User</button>
      </a>
    </div>
   
<div class="px-[10px] py-8 w-full">
  <div class="shadow overflow-hidden rounded border-b border-gray-200">
    <table class="min-w-full bg-white">
      <thead class="bg-gray-800 text-white">
        <tr>
          <th class="text-left py-3 px-4 uppercase font-semibold text-sm">ID</th>
          <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Full Names</th>
          <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Email</th>
          <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Action</td>
        </tr>
      </thead>
      @foreach($users as $user)
    <tbody class="text-gray-700">
      <tr>
        <td class=" text-left py-3 px-4">{{$user->id}}</td>
        <td class="text-left py-3 px-4">{{$user->name}}</td>
        <td class="text-left py-3 px-4">{{$user->email}}</td>
        <td class="text-left py-3 px-4">
          <ul class="flex gap-5">
            <a href="/users/{{$user->id}}/edit">
              <li>Edit</li>
            </a>
            <form method="POST" action="/users/{{$user->id}}">
              @csrf
              @method('DELETE')
              <button class="text-red-500"><i class="fa-solid fa-trash"></i> Delete</button>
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
    <p>No users found</p>
    @endunless

  </div>

  <div class="mt-6 p-4">
    {{$users->links()}}
  </div>
</x-layout>