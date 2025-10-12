<x-layout>
  <x-landing :title="$title"></x-landing>
  <x-content></x-content>
  <div class="isi">
    <h2 class="text-white font-bold text-[50px] mx-20 text-center mb-2 border-b border-gray-400/50">Latest post</h2>
    <x-posted :posts="$posts"></x-posted>
  </div>
</x-layout>