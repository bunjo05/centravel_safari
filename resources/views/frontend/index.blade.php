<x-frontLayout>

@section('title')
Home || {{config('app.name')}}
@endsection
@section('meta_description')
Best memorable tour in Uganda.
@endsection
@section('meta_keyword')
Pearl of Africa, Tour in Uganda, Best bird watching, About Uganda
@endsection

<div className="text-white main flex justify-center items-center">
    <video
    class=""
    style="object-fit: cover"
    src="/images/running zebras.mp4"
    autoPlay
    loop
    muted
    playsInline>
    <div style="" className="content max-w-[800px] items-center mt-[100px] mx-auto flex justify-center z-5 text-center">
        <h1 className="text-[40px] font-bold md:py-6">
          Your Choice for all Safaris
        </h1>
        <div className="flex justify-center items-center">
          <p className="text-[30px] font-bold py-4">We are</p>
          <p
            className="text-[30px] font-bold md:pl-4 pl-2"
            {{-- strings={["Affordable", "Flexible", "Trustable"]} --}}
          >
          Hi There!
          </p>
        </div>
        <button className="bg-[#F3A800] hover:bg-[#824026] border-b-[#fff] hover:border-[2px] hover:font-bold w-[200px] rounded-md font-medium my-7 mx-auto py-2 text-black hover:text-white">
          Get Started
        </button>
      </div>
    
    {{-- <div class="z-100">
    <h1>
        Hi There!        
    </h1>
    <p>Where would you like to go?</p>
</div> --}}
</div>

<div class="grid grid-auto-fit gap-[20px] py-[80px] -mb-[40px] px-[40px] justify-between text-[#66747C]">
    <div class="flex gap-[20px]  items-center md:pb-0 pb-[10px] md:border-b-[0px] md:border-b border-b-2 border-b">
        <i class="text-[35px]"><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512"><path d="M352 256c0 22.2-1.2 43.6-3.3 64H163.3c-2.2-20.4-3.3-41.8-3.3-64s1.2-43.6 3.3-64H348.7c2.2 20.4 3.3 41.8 3.3 64zm28.8-64H503.9c5.3 20.5 8.1 41.9 8.1 64s-2.8 43.5-8.1 64H380.8c2.1-20.6 3.2-42 3.2-64s-1.1-43.4-3.2-64zm112.6-32H376.7c-10-63.9-29.8-117.4-55.3-151.6c78.3 20.7 142 77.5 171.9 151.6zm-149.1 0H167.7c6.1-36.4 15.5-68.6 27-94.7c10.5-23.6 22.2-40.7 33.5-51.5C239.4 3.2 248.7 0 256 0s16.6 3.2 27.8 13.8c11.3 10.8 23 27.9 33.5 51.5c11.6 26 20.9 58.2 27 94.7zm-209 0H18.6C48.6 85.9 112.2 29.1 190.6 8.4C165.1 42.6 145.3 96.1 135.3 160zM8.1 192H131.2c-2.1 20.6-3.2 42-3.2 64s1.1 43.4 3.2 64H8.1C2.8 299.5 0 278.1 0 256s2.8-43.5 8.1-64zM194.7 446.6c-11.6-26-20.9-58.2-27-94.6H344.3c-6.1 36.4-15.5 68.6-27 94.6c-10.5 23.6-22.2 40.7-33.5 51.5C272.6 508.8 263.3 512 256 512s-16.6-3.2-27.8-13.8c-11.3-10.8-23-27.9-33.5-51.5zM135.3 352c10 63.9 29.8 117.4 55.3 151.6C112.2 482.9 48.6 426.1 18.6 352H135.3zm358.1 0c-30 74.1-93.6 130.9-171.9 151.6c25.5-34.2 45.2-87.7 55.3-151.6H493.4z"/></svg></i>
        <div>
            <h2 class="text-[#3B444F] font-bold text-[20px]">150 + Destinations</h2>
            <p>Our expert team handpicked all destinations in this site</p>
        </div>
    </div>
    <div class="flex gap-[20px] items-center md:pb-0 pb-[10px] md:border-b-[0px] md:border-b border-b-2 border-b">
        <i class="text-[35px]"><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512"><path d="M345 39.1L472.8 168.4c52.4 53 52.4 138.2 0 191.2L360.8 472.9c-9.3 9.4-24.5 9.5-33.9 .2s-9.5-24.5-.2-33.9L438.6 325.9c33.9-34.3 33.9-89.4 0-123.7L310.9 72.9c-9.3-9.4-9.2-24.6 .2-33.9s24.6-9.2 33.9 .2zM0 229.5V80C0 53.5 21.5 32 48 32H197.5c17 0 33.3 6.7 45.3 18.7l168 168c25 25 25 65.5 0 90.5L277.3 442.7c-25 25-65.5 25-90.5 0l-168-168C6.7 262.7 0 246.5 0 229.5zM144 144a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z"/></svg></i>
        <div>
            <h2 class="text-[#3B444F] font-bold text-[20px]">Best Price Guarantee</h2>
            <p>Price match within 48 hours of order confirmation</p>
        </div>
    </div>
    <div class="flex gap-[20px]  items-center md:pb-0 pb-[10px] md:border-b-[0px] md:border-b border-b-2 border-b">
        <i class="text-[35px]"><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512"><path d="M256 48C141.1 48 48 141.1 48 256v40c0 13.3-10.7 24-24 24s-24-10.7-24-24V256C0 114.6 114.6 0 256 0S512 114.6 512 256V400.1c0 48.6-39.4 88-88.1 88L313.6 488c-8.3 14.3-23.8 24-41.6 24H240c-26.5 0-48-21.5-48-48s21.5-48 48-48h32c17.8 0 33.3 9.7 41.6 24l110.4 .1c22.1 0 40-17.9 40-40V256c0-114.9-93.1-208-208-208zM144 208h16c17.7 0 32 14.3 32 32V352c0 17.7-14.3 32-32 32H144c-35.3 0-64-28.7-64-64V272c0-35.3 28.7-64 64-64zm224 0c35.3 0 64 28.7 64 64v48c0 35.3-28.7 64-64 64H352c-17.7 0-32-14.3-32-32V240c0-17.7 14.3-32 32-32h16z"/></svg></i>
        <div>
            <h2 class="text-[#3B444F] font-bold text-[20px]">Top Notch Support</h2>
            <p>We are here to help, before, during, and even after your trip.</p>
        </div>
    </div>
</div>


<div class="px-[40px] my-[40px] flex flex-col w-full gap-5 bg-[#29A49A] text-[#fff] md:rounded-r-full py-[30px]">
    <h2 class="text-[30px] font-bold">Our Services</h2>
    <div class="md:flex gap-2 grid grid-auto-fit text-[30px] justify-between md:h-[100px]">
        <div class="bg-[#E1BD37] hover:border-[2px] hover:border-[#fff] hover:font-bold w-full flex flex-col gap-2 rounded-md justify-center items-center py-[10px]">
            <i><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512"><path d="M192 93.7C192 59.5 221 0 256 0c36 0 64 59.5 64 93.7l0 66.3L497.8 278.5c8.9 5.9 14.2 15.9 14.2 26.6v56.7c0 10.9-10.7 18.6-21.1 15.2L320 320v80l57.6 43.2c4 3 6.4 7.8 6.4 12.8v42c0 7.8-6.3 14-14 14c-1.3 0-2.6-.2-3.9-.5L256 480 145.9 511.5c-1.3 .4-2.6 .5-3.9 .5c-7.8 0-14-6.3-14-14V456c0-5 2.4-9.8 6.4-12.8L192 400V320L21.1 377C10.7 380.4 0 372.7 0 361.8V305.1c0-10.7 5.3-20.7 14.2-26.6L192 160V93.7z"/></svg></i>
            <h2 class="text-[15px] text-[#000]">International Tours</h2>
        </div>
        <div class="bg-[#E1BD37] hover:border-[2px] hover:border-[#fff] hover:font-bold w-full flex flex-col gap-2 rounded-md justify-center items-center py-[10px]">
            <i><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 384 512"><path d="M192 48a48 48 0 1 1 96 0 48 48 0 1 1 -96 0zm51.3 182.7L224.2 307l49.7 49.7c9 9 14.1 21.2 14.1 33.9V480c0 17.7-14.3 32-32 32s-32-14.3-32-32V397.3l-73.9-73.9c-15.8-15.8-22.2-38.6-16.9-60.3l20.4-84c8.3-34.1 42.7-54.9 76.7-46.4c19 4.8 35.6 16.4 46.4 32.7L305.1 208H336V184c0-13.3 10.7-24 24-24s24 10.7 24 24v55.8c0 .1 0 .2 0 .2s0 .2 0 .2V488c0 13.3-10.7 24-24 24s-24-10.7-24-24V272H296.6c-16 0-31-8-39.9-21.4l-13.3-20zM81.1 471.9L117.3 334c3 4.2 6.4 8.2 10.1 11.9l41.9 41.9L142.9 488.1c-4.5 17.1-22 27.3-39.1 22.8s-27.3-22-22.8-39.1zm55.5-346L101.4 266.5c-3 12.1-14.9 19.9-27.2 17.9l-47.9-8c-14-2.3-22.9-16.3-19.2-30L31.9 155c9.5-34.8 41.1-59 77.2-59h4.2c15.6 0 27.1 14.7 23.3 29.8z"/></svg></i>
            <h2 class="text-[15px] text-[#000]">Adventure Tours</h2>
        </div>
        <div class="bg-[#E1BD37] hover:border-[2px] hover:border-[#fff] hover:font-bold w-full flex flex-col gap-2 rounded-md justify-center items-center py-[10px]">
            <i><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512"><path d="M184 48H328c4.4 0 8 3.6 8 8V96H176V56c0-4.4 3.6-8 8-8zm-56 8V96H64C28.7 96 0 124.7 0 160v96H192 320 512V160c0-35.3-28.7-64-64-64H384V56c0-30.9-25.1-56-56-56H184c-30.9 0-56 25.1-56 56zM512 288H320v32c0 17.7-14.3 32-32 32H224c-17.7 0-32-14.3-32-32V288H0V416c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V288z"/></svg></i>
            <h2 class="text-[15px] text-[#000]">Business Tours</h2>
        </div>
        <div class="bg-[#E1BD37] hover:border-[2px] hover:border-[#fff] hover:font-bold w-full flex flex-col gap-2 rounded-md justify-center items-center py-[10px]">
            <i><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 640 512"><path d="M160 0a64 64 0 1 1 0 128A64 64 0 1 1 160 0zM88 480V400H70.2c-10.9 0-18.6-10.7-15.2-21.1l31.1-93.4L57.5 323.3c-10.7 14.1-30.8 16.8-44.8 6.2s-16.8-30.7-6.2-44.8L65.4 207c22.4-29.6 57.5-47 94.6-47s72.2 17.4 94.6 47l58.9 77.7c10.7 14.1 7.9 34.2-6.2 44.8s-34.2 7.9-44.8-6.2l-28.6-37.8L265 378.9c3.5 10.4-4.3 21.1-15.2 21.1H232v80c0 17.7-14.3 32-32 32s-32-14.3-32-32V400H152v80c0 17.7-14.3 32-32 32s-32-14.3-32-32zM480 0a64 64 0 1 1 0 128A64 64 0 1 1 480 0zm-8 384v96c0 17.7-14.3 32-32 32s-32-14.3-32-32V300.5L395.1 321c-9.4 15-29.2 19.4-44.1 10s-19.4-29.2-10-44.1l51.7-82.1c17.6-27.9 48.3-44.9 81.2-44.9h12.3c33 0 63.7 16.9 81.2 44.9L619.1 287c9.4 15 4.9 34.7-10 44.1s-34.7 4.9-44.1-10L552 300.5V480c0 17.7-14.3 32-32 32s-32-14.3-32-32V384H472z"/></svg></i>
            <h2 class="text-[15px] text-[#000]">Honeymoon Tours</h2>
        </div>
        <div class="bg-[#E1BD37] hover:border-[2px] hover:border-[#fff] hover:font-bold w-full flex flex-col gap-2 rounded-md justify-center items-center py-[10px]">
            <i><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 640 512"><path d="M351.2 4.8c3.2-2 6.6-3.3 10-4.1c4.7-1 9.6-.9 14.1 .1c7.7 1.8 14.8 6.5 19.4 13.6L514.6 194.2c8.8 13.1 13.4 28.6 13.4 44.4v73.5c0 6.9 4.4 13 10.9 15.2l79.2 26.4C631.2 358 640 370.2 640 384v96c0 9.9-4.6 19.3-12.5 25.4s-18.1 8.1-27.7 5.5L431 465.9c-56-14.9-95-65.7-95-123.7V224c0-17.7 14.3-32 32-32s32 14.3 32 32v80c0 8.8 7.2 16 16 16s16-7.2 16-16V219.1c0-7-1.8-13.8-5.3-19.8L340.3 48.1c-1.7-3-2.9-6.1-3.6-9.3c-1-4.7-1-9.6 .1-14.1c1.9-8 6.8-15.2 14.3-19.9zm-62.4 0c7.5 4.6 12.4 11.9 14.3 19.9c1.1 4.6 1.2 9.4 .1 14.1c-.7 3.2-1.9 6.3-3.6 9.3L213.3 199.3c-3.5 6-5.3 12.9-5.3 19.8V304c0 8.8 7.2 16 16 16s16-7.2 16-16V224c0-17.7 14.3-32 32-32s32 14.3 32 32V342.3c0 58-39 108.7-95 123.7l-168.7 45c-9.6 2.6-19.9 .5-27.7-5.5S0 490 0 480V384c0-13.8 8.8-26 21.9-30.4l79.2-26.4c6.5-2.2 10.9-8.3 10.9-15.2V238.5c0-15.8 4.7-31.2 13.4-44.4L245.2 14.5c4.6-7.1 11.7-11.8 19.4-13.6c4.6-1.1 9.4-1.2 14.1-.1c3.5 .8 6.9 2.1 10 4.1z"/></svg></i>
            <h2 class="text-[15px] text-[#000]">Religious Tours</h2>
        </div>
        <div class="bg-[#E1BD37] hover:border-[2px] hover:border-[#fff] hover:font-bold w-full flex flex-col gap-2 rounded-md justify-center items-center py-[10px]">
            <i><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 640 512"><path d="M160 0a64 64 0 1 1 0 128A64 64 0 1 1 160 0zM88 480V400H70.2c-10.9 0-18.6-10.7-15.2-21.1l31.1-93.4L57.5 323.3c-10.7 14.1-30.8 16.8-44.8 6.2s-16.8-30.7-6.2-44.8L65.4 207c22.4-29.6 57.5-47 94.6-47s72.2 17.4 94.6 47l58.9 77.7c10.7 14.1 7.9 34.2-6.2 44.8s-34.2 7.9-44.8-6.2l-28.6-37.8L265 378.9c3.5 10.4-4.3 21.1-15.2 21.1H232v80c0 17.7-14.3 32-32 32s-32-14.3-32-32V400H152v80c0 17.7-14.3 32-32 32s-32-14.3-32-32zM480 0a64 64 0 1 1 0 128A64 64 0 1 1 480 0zm-8 384v96c0 17.7-14.3 32-32 32s-32-14.3-32-32V300.5L395.1 321c-9.4 15-29.2 19.4-44.1 10s-19.4-29.2-10-44.1l51.7-82.1c17.6-27.9 48.3-44.9 81.2-44.9h12.3c33 0 63.7 16.9 81.2 44.9L619.1 287c9.4 15 4.9 34.7-10 44.1s-34.7 4.9-44.1-10L552 300.5V480c0 17.7-14.3 32-32 32s-32-14.3-32-32V384H472z"/></svg></i>
            <h2 class="text-[15px] text-[#000]">Trip Planning</h2>
        </div>
    </div>
</div>


{{-- <div class="flex gap-[30px] px-[40px] h-[400px] my-[60px]">
  <div class="flex flex-col gap-[10px text-[15px]">
    <h2 class="text-[30px] font-bold">Destinations</h2>
    <p>Africa made easy with luxury safari holidays to Uganda, Source of the Nile, WaterFalls, Game Drives</p>
  </div>
  <img class="w-[400px] object-cover" src="{{asset('/images/homeImage.jpg')}}" alt="">
</div> --}}


{{-- <div class="px-[40px] flex flex-col gap-5 bg-[#F8F9FA] py-[40px] my-[20px]">
    <h2 class="text-[30px] font-bold">Top Destinations</h2>    

<div class="flex justify-evenly gap-5">

    <div class="w-[300px] bg-[#fff] border-[1px] hover:shadow-[#000] hover:shadow-md border-[#1C776F] pb-[10px] rounded-b-md">
    <img class="h-[150px] w-full object-cover" src="/images/screen.png" alt="">
<div class="flex flex-col gap-[5px] px-[10px]">
    <h2 class="text-[20px] text-[#1C776F] hover:font-bold">
        Queen Elizabeth National Park
    </h2>
    <div class="flex items-center gap-2">
        <i><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 384 512"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg></i>
        <p>Western Uganda</p>
    </div>
        <div class="flex gap-[1px] justify-between">
        <div class="flex items-center gap-[1px]">
        <p class="text-[25px] font-bold">$300</p>
        <p>/night</p>
        </div>
        <button class="bg-[#1C776F] hover:bg-[#36BCA1] text-[#fff] px-[10px] rounded-md">Book Now</button>
        </div>
    </div>
    </div>

           
    </div>
    </div>
</div> --}}

<div class="px-[40px] bg-[#FFF7ED] py-[60px] -mt-[20px] text-[50px] grid grid-auto-fit gap-5 text-center justify-between">
    <div class="flex flex-col gap-2">
        <i class="flex justify-center"><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512"><path d="M464 256A208 208 0 1 1 48 256a208 208 0 1 1 416 0zM0 256a256 256 0 1 0 512 0A256 256 0 1 0 0 256zM232 120V256c0 8 4 15.5 10.7 20l96 64c11 7.4 25.9 4.4 33.3-6.7s4.4-25.9-6.7-33.3L280 243.2V120c0-13.3-10.7-24-24-24s-24 10.7-24 24z"/></svg></i>
        <h2 class="text-[25px] font-bold">24/7 On-Safari Support</h2>
        <p class="text-[15px]">Always there for you, from before you travel to after you return home.</p>
    </div>
    <div class="flex flex-col gap-2">
        <i class="flex justify-center"><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 576 512"><path d="M565.6 36.2C572.1 40.7 576 48.1 576 56V392c0 10-6.2 18.9-15.5 22.4l-168 64c-5.2 2-10.9 2.1-16.1 .3L192.5 417.5l-160 61c-7.4 2.8-15.7 1.8-22.2-2.7S0 463.9 0 456V120c0-10 6.1-18.9 15.5-22.4l168-64c5.2-2 10.9-2.1 16.1-.3L383.5 94.5l160-61c7.4-2.8 15.7-1.8 22.2 2.7zM48 136.5V421.2l120-45.7V90.8L48 136.5zM360 422.7V137.3l-144-48V374.7l144 48zm48-1.5l120-45.7V90.8L408 136.5V421.2z"/></svg></i>
        <h2 class="text-[25px] font-bold">Tailor-made Tour & Safaris</h2>
        <p class="text-[15px]">Unique personal suggestions – no obligation.</p>
    </div>
    <div class="flex flex-col gap-2">
        <i class="flex justify-center"><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 448 512"><path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"/></svg></i>
        <h2 class="text-[25px] font-bold">Best Price Guarantee</h2>
        <p class="text-[15px]">Unbeatable like-for-like itinerary pricing.</p>
    </div>
</div>

<div class="px-[40px] flex flex-col gap-5  py-[40px]">
    <h2 class="text-[30px] font-bold">Regions</h2>
    <div class="grid grid-auto-fit gap-5 justify-evenly text-[#fff]">
        <div class="">
            <img class="h-[200px] w-full object-cover" src="/images/nile.jpg" alt="">
            <div class="bg-[#1C776F] gap-5 py-[5px] px-[10px] flex justify-between rounded-b-lg">         
            <h2>Eastern Uganda</h2>
            <p>({{$easternTrip}})</p>
            </div>
        </div>

        <div>
            <img class="h-[200px] w-full object-cover" src="/images/homeImage.jpg" alt="">
            <div class="bg-[#1C776F] gap-5 py-[5px] px-[10px] flex justify-between rounded-b-lg">         
            <h2>Western Uganda</h2>
            <p>({{$westernTrip}})</p>
            </div>
        </div>

        <div>
            <img class="h-[200px] w-full object-cover" src="/images/giraffe.jpg" alt="">
            <div class="bg-[#1C776F] gap-5 py-[5px] px-[10px] flex justify-between rounded-b-lg">         
            <h2>Northern Uganda</h2>
            <p>({{$northernTrip}})</p>
            </div>
        </div>

        <div>
            <img class="h-[200px] w-full object-cover" src="/images/central.png" alt="">
            <div class="bg-[#1C776F] gap-5 py-[5px] px-[10px] flex justify-between rounded-b-lg">         
            <h2>Central Uganda</h2>
            <p>({{$centralTrip}})</p>
            </div>
        </div>

    </div>
</div>

<div class="md:flex grid grid-auto-fit gap-[30px] w-full justify-evenly py-[70px] bg-[#F5F5F5] border-b-[10px] border-b-[#fff] px-[40px]">
    <div>
        <h2 class="text-[25px] font-bold text-[#1A2B48]">Get Updates & More</h2>
        <p class="text-[#5E6D77]">Thoughtful thoughts to your inbox</p>
    </div>

    <form action="{{url('subscribe')}}" method="POST" enctype="multipart/form-data">
        @csrf
    <div class="flex gap-[10px]">
        <input class="shadow appearance-none border rounded w-[400px] py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" name="email" value="{{old('email')}}" type="email" placeholder="Enter Your Email Address"/>
        <button class="bg-[#1C776F] hover:bg-[#36BCA1] text-[#fff]  px-[10px] rounded-md">Subscribe</button>
    </div>
    </form>
</div>

</x-frontLayout>