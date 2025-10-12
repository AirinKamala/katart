<div class="grid gap-8 lg:grid-cols-3 md:grid-cols-2 grid-cols-1 px-15 py-3">
    @foreach ($posts as $post)
      <x-card :post="$post" :posts="$posts"></x-card>
    @endforeach
  </div>