@props(['active' => false])

<a {{ $attributes->merge([
  'class' => 
  'hover:bg-white/10 font-semibold -mx-3 block rounded-lg px-3 py-2 ' . 
  ($active ? 'text-gray-400' : 'text-white')
]) }} aria-current="{{ $active ? 'page' : false }}">
  {{ $slot }}
</a>
