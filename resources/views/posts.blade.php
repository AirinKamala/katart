<x-layout>
    
<section>
  <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
      <div class="mx-auto max-w-screen-sm text-center lg:mb-16 mb-8">
          <h2 class="mb-4 text-3xl lg:text-4xl my-10 tracking-tight font-extrabold text-gray-900 dark:text-white">
              Our Blog
          </h2>
      </div> 
      <x-posted :posts="$posts"></x-posted>
  </div>
</section>

</x-layout>