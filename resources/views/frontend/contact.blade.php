<x-frontLayout>

@section('title')
Contact Us || {{config('app.name')}}
@endsection

@section('meta_title')
Cheapest safari in Uganda :: {{config('app.name')}}
@endsection

@section('meta_description')
Best memorable tour in Uganda.
@endsection
@section('meta_keyword')
Pearl of Africa, Tour in Uganda, Best bird watching, About Uganda
@endsection

    <section class="mt-[100px] flex flex-col items-center gap-[20px] px-[40px]">
      
        <div class="px-[30px] w-[700px] bg-[#fff] pt-[0] pb-[50px] rounded-lg">
        <h1 class="text-[40px] font-bold">Let's Talk</h1>
        <p>To request a qoute or wish to have further details about our service, contact us directly or fill out the form and we will get back to you promptly.</p>

        <form method="POST" action="{{url('contact')}}" enctype="multipart/form-data">
            @csrf

            <div class="flex flex-col gap-5 mt-[20px]">
                <div class="w-full">
                    <label class="tracking-wide text-gray-700 mb-2 font-bold text-[15px]" for="name">
                        Full Names:
                      </label>
                      <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" name="names" value="{{old('names')}}" type="text" placeholder="Full Names"/>
                </div>
                <div class="w-full">
                    <label class="tracking-wide text-gray-700 mb-2 font-bold text-[15px]" for="email">
                        Email Address:
                      </label>
                      <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" name="email" value="{{old('email')}}" type="email" placeholder="Email Address"/>
                </div>
                <div class="w-full">
                    <label class="tracking-wide text-gray-700 mb-2 font-bold text-[15px]" for="country">
                        Country:
                      </label>
                      <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" name="country" value="{{old('country')}}" type="text" placeholder="Country"/>
                </div>
                <div class="w-full">
                    <label class="tracking-wide text-gray-700 mb-2 font-bold text-[15px]" for="subject">
                        Reason for contacting:
                      </label>
                      <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" name="subject" value="{{old('subject')}}" type="text" placeholder="Subject"/>
                </div>
                <div class="w-full">
                    <label class="tracking-wide text-gray-700 mb-2 font-bold text-[15px]" for="subject">
                       Message:
                      </label>
                      <textarea class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" name="message" value="{{old('subject')}}" cols="30" rows="10"></textarea>
                </div>
                <button class="w-full bg-[#1C776F] text-[#fff] text-[20px] hover:font-bold rounded-md py-[5px]">Send Message</button>

            </div>

        </form>
        </div>

       {{-- </div>
       <div class="flex flex-col gap-5 items-center px-[30px]">
        <img class="w-[200px]" src="{{asset('/images/chat.svg')}}" alt="">

        <div class="flex flex-col gap-5 text-[20px]">
        <div class="flex gap-[5px] items-center">
            <svg xmlns="http://www.w3.org/2000/svg" height="2em" viewBox="0 0 384 512"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>
            <p>Plot 3118, Block 206, Kawempe - Ttula Road, Kampala (Uganda)</p>
        </div>
        <div class="flex gap-[5px] items-center">
            <svg xmlns="http://www.w3.org/2000/svg" height="2em" viewBox="0 0 512 512"><path d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 167c13.7-11.2 18.4-30 11.6-46.3l-40-96z"/></svg>
            <a href="tel:+256755634165">+256755634165</a>
        </div>
        <div class="flex gap-[5px] items-center">
            <svg xmlns="http://www.w3.org/2000/svg" height="2em" viewBox="0 0 512 512"><path d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48H48zM0 176V384c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V176L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z"/></svg>
         <a href="mailto:centravelsafari@gmail.com">centravelsafaris@gmail.com</a>
        </div>
    </div>
        </div> --}}
        {{-- </div> --}}
    </section>
</x-frontLayout>