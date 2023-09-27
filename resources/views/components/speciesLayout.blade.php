@props(['speciesCsv'])

@php
$species = explode(',', $speciesCsv);
@endphp
<div class="grid grid-auto-fit">
    @foreach($species as $specie)
    <div class="flex gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zm0-352a96 96 0 1 1 0 192 96 96 0 1 1 0-192z"/></svg>
        {{$specie}}
    </div>
    @endforeach
</div>