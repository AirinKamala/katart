<x-layout>
    <article class="lg:mx-50 lg:my-15 mt-10 p-6 bg-white my-10 rounded-lg shadow-md dark:bg-gray-800 dark:border-gray-700">
        <h1 class="mb-5 text-3xl font-bold tracking-tight text-gray-900 dark:text-white">
            <a href="/posts/{{ $post->slug }}">{{ $post->title }}</a>
        </h1>
        <hr class="border-gray-700 ">
        <p class="mb-5 font-light text-gray-500 dark:text-gray-400 p-8">
            {{ $post->content }}
        </p>
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <img class="w-7 h-7 rounded-full"
                    src="https://flowbite.s3.amazonaws.com/blocks/marketing-ui/avatars/jese-leos.png" alt="Avatar" />
                <span class="font-medium dark:text-white">
                    Anonymous
                </span>
                <div class="flex justify-between items-center text-gray-500">
                    <span class="text-sm">{{ $post->created_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    </article>
</x-layout>