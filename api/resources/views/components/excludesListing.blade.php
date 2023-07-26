@props(['tripExcludesCsv'])

@php
$tripExcludes = explode(',', $tripExcludesCsv);
@endphp
<div>
  @foreach($tripExcludes as $excludes)
  <ul>
    <li class="text-center">{{$excludes}}</li>
  </ul>
  @endforeach
</div>
