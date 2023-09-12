@props(['descriptionCsv'])

@php
$description = explode('..', $descriptionCsv);
@endphp
<div>
    <div>
    @foreach($description as $desc)
   
        <p>{{$desc}}</p>

@endforeach
</div>
</div>