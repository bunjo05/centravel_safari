<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" href="images/favicon.ico" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
    integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <script src="//unpkg.com/alpinejs" defer></script>
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">

</head>

  <title>Admin Dashboard || Centravel Safari</title>
</head>

<body>
  <div class="flex fixed top-0 w-full justify-between px-[30px] py-[10px] bg-[#1C2434] text-[#fff]">
    <div>
      <h2>Admin Dashboard</h2>
    </div>

  <div class="flex gap-[40px]">
    <div>
      @auth
      Welcome back <span class="font-bold">{{auth()->user()->name}}</span>!
      @endauth
    </div>

    
      <div class="bg-[#fff] rounded-md hover:font-bold text-[#000] px-[15px] py-[5px]">
        <form class="inline " method="POST" action="/logout">
          @csrf
        <button type="submit">
        Logout
      </button>
    </form>
  </div>

</div>

  </div>
  <div class="mt-[60px] ml-[10px]">
  <div class="h-screen fixed w-[200px] text-[#fff] bg-[#1C2434] rounded-md px-[20px]">
    <ul class="flex flex-col gap-[10px] py-[20px]">
      <a href="/admin/dashboard">
      <li>Dashboard</li>
      </a>
      <a href="/admin/trips">
      <li>Trips</li>
      </a> 

      <a href="/admin/trip-type">
        <li>Trip Type</li>
        </a>

      <a href="/admin/species">
        <li>Species</li>
        </a>

      <a href="/admin/bookings">
      <li>Bookings</li>
      </a>

      <a href="/admin/includes">
        <li>Includes</li>
        </a>

        <a href="/admin/excludes">
          <li>Excludes</li>
          </a>

          <a href="/admin/suitables">
            <li>Suitable</li>
            </a>

            <a href="/admin/sites">
              <li>Sites</li>
              </a>

            <a href="/admin/regions">
              <li>Regions</li>
              </a>

      <a href="/admin/contacts">
        <li>Contact</li>
      </a>

      <a href="/admin/subscribe">
        <li>Subscribe</li>
      </a>

      {{-- <a href="/admin/chats">
        <li>Chat</li>
      </a> --}}

      <a href="/admin/users">
      <li>Users</li>
      </a>

     
   
     
    </ul>
  </div>
  <div class="ml-[210px]">
    {{$slot}}
  </div>
</div>
  <x-flash-message />
</body>

</html>