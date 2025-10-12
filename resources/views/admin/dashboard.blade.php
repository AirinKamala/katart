<x-layout>
    <h1 class="text-left ml-4 mt-10 text-white font-bold text-2xl">{{ $title }}</h1>
    <hr class="border-gray-400 border-4 rounded-md mt-2 mx-4">
    <button class="text-white text-left bg-green-500 rounded-md mt-10 ml-10 p-3" href="admin.create">+ Create new Post</button>
    <table class="text-white test-xs m-10">
        <thead>
            <th class="p-3 bg-cyan-800 rounded-l">Image</th>
            <th class="p-3 bg-cyan-800">Title</th>
            <th class="p-3 bg-cyan-800">Content</th>
            <th class="p-3 bg-cyan-800 rounded-r">Action</th>
        </thead>
        @foreach ($posts as $post)
            <tr class="border-b ">
                <td class="p-2">
                    @php
                        $path = public_path('images/' . $post->image);
                    @endphp
                    @if($post->image && file_exists($path))
                        <img src="{{ asset('images/' . $post->foto)}}" alt="{{$item->tuile}}"
                            class="rounded-lg sm:w-40 md:w-50 lg:w-65 md:h-40 object-cover mx-auto">
                    @else

                        <img src="{{ asset('images/nophoto.jpg') }}" alt="{{ $post->title }}"
                            class="rounded-lg sm:w-40 md:w-50 lg:w-65 md:h-40 object-cover mx-auto">
                    @endif
                </td>
                <td class="p-2">{{$post->title}}</td>
                <td class="p-2">{{Str::limit($post->content, 50)}}</td>
                <td class="p-2">
                    <button class="bg-green-500 rounded-md p-1.5 m-2 capitalize">edit</button>
                    <button class="bg-red-500 rounded-md p-1.5 m-2 capitalize">delete</button>
                </td>
            </tr>
        @endforeach
    </table>
</x-layout> 