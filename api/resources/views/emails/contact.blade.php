<x-mail::message>
# Contact from {{$names}}

{{$message}}

<x-mail::button :url="'https://google.com'">
Visit us
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
