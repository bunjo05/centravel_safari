@props(['regionsCsv'])

@php
    $regions = explode(',', $regionsCsv);
@endphp

<ul>
    @foreach($regions as $region)
        <a href="/?region={{$region}}">{{$region}}</a>
    @endforeach
</ul>