@if(session()->has('message'))
<div x-data="{show: true}" x-init="setTimeout(() => show = false, 3000)" x-show="show"
  class="fixed bottom-0 left-1/2 transform -translate-x-1/2 bg-[#1C776F] text-white px-48 py-3">
  <p>
    {{session('message')}}
  </p>
</div>
@endif