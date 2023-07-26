<x-layout>
    <div>
        <header>
            Terms and Conditions
        </header>
    </div>
    <form method="POST" action="/terms" enctype="multipart/form-data">
    @csrf
    <div>
        <textarea name="terms" id="terms" cols="30" rows="10"></textarea>
        @error('terms')
        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>
    </form>
</x-layout>