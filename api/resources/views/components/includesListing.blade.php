@props(['tripIncludesCsv'])

@php
$tripIncludes = explode(',', $tripIncludesCsv);
@endphp
<div>
  @foreach($tripIncludes as $includes)
  <ul>
    <li>{{$includes}}</li>
  </ul>
  @endforeach
</div>
