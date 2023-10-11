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
  
  <title>@yield('title')</title>
  <meta name="title" content="@yield('meta_title')">
  <meta name="description" content="@yield('meta_description')">
  <meta name="keywords" content="@yield('meta_keyword')">
  <meta name="author" content="Centravel Safaris">
</head>

<body>

    <div class="fixed top-0 z-10 w-full md:flex justify-between bg-[#814126] text-[#fff] px-[20px] py-[5px] z-20">
        <div class="flex gap-[10px] justify-center items-center">
          <a class="flex items-center" href="/">
            <img class="w-[70px]" src="/images/centravel_logo.svg" alt="">
            <h1 class="text-[20px] uppercase w-[100px] font-bold">Centravel Safaris</h1>
          </a>
          </div>
        <ul class="flex gap-[30px] justify-between py-[20px] items-center">
            <li><a href="/">Home</a></li>
            <li><a href="/about-us">About Us</a></li>
            <li><a href="/trips">Destinations</a></li>
            {{-- <li>Travel FAQs</li> --}}
            {{-- <li><a href="/about-uganda">About Uganda</a></li> --}}
            {{-- <li>Hotel</li>
            <li>Volunteer</li>
            <li>Blog</li> --}}
            <li><a href="/contact"> Contact </a></li>
        </ul>
    </div>
  </div>
  <div>
    {{$slot}}
  </div>

  <x-flash-message />
  <footer class="mt-[20px] rounded-t-[20px] mx-[5px] shadow-[60px_0_35px_15px_rgba(0,0,0,0.3)]">
    <div class="md:flex grid grid-auto-fit gap-[40px] justify-between px-[40px] py-[50px]">
      <div class="flex flex-col gap-[20px]">
        <div>
        <h2 class="uppercase text-[15px] font-bold pb-[20px]">Need help?</h2>
        <hr>
      </div>
        <div class="border-l-[#5191FB] flex flex-col gap-2 pl-[20px] border-l-[2px]">
        <h2>Call Us</h2>
        <a class="text-[20px] font-bold" href="tel:+256755634165">+256755634165</a>
      </div>
      <div class="border-l-[#5191FB] flex flex-col gap-2 pl-[20px] border-l-[2px]">
        <h2>Email for us</h2>
        <a class="text-[20px] font-bold" href="mailto:support@centravelsafaris.com">support@centravelsafaris.com</a>
      </div>
      <div class="border-l-[#5191FB] flex flex-col gap-2 pl-[20px] border-l-[2px]">
        <h2>Follow Us</h2>
        <div class="flex justify-between mt-[10px] text-[25px]">
          <i><svg class="" xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 320 512"><path d="M279.14 288l14.22-92.66h-88.91v-60.13c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S260.43 0 225.36 0c-73.22 0-121.08 44.38-121.08 124.72v70.62H22.89V288h81.39v224h100.17V288z"/></svg></i>
          <i><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512"><path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/></svg></i>
          <i><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 576 512"><path d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z"/></svg></i>
        </div>
      </div>
      </div>
      <div>
        <h2 class="uppercase text-[15px] font-bold pb-[20px]">Company</h2>
        <hr>
        <ul class="flex flex-col gap-[20px] mt-[20px]">
          <li><a href="/about-us">About Us</a></li>
          {{-- <li>Community Blog</li>
          <li>Rewards</li> --}}
          <li><a href="/contact">Contact Us</a></li>
          {{-- <li>Meet the Team</li> --}}
        </ul>
      </div>
      <div>
        <h2 class="uppercase text-[15px] font-bold pb-[20px]">Support</h2>
        <hr>
        <ul class="flex flex-col gap-[20px] mt-[20px]">
          <li>Affiliate Program</li>
          <li><a href="/contact">Contact Us</a></li>
          <li>Privacy Policy</li>
        </ul>
      </div>
    </div>
    <hr>
    <div class="flex justify-center py-[40px] text-[15px]">
       <p class="text-[18px] font-bold">Copyright &copy {{ date('Y') }} by Centravel Safari Limited</p>
    </div>
  </footer>
  
</body>

</html>