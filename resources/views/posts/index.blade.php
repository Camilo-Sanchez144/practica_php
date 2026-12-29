<x-app-layout>
    <h1>Aqui se mostrarán todos los post</h1>
    <a href="{{ route('posts.create') }}">
        Nuevo Post
    </a>
    <ul class="list-disc pl-6">
        @foreach ($posts as $post)
            <li>
                <a href="/posts/{{ $post->id }}" class="text-blue-600 underline">
                    {{ $post->title }}
                </a>
            </li>
        @endforeach
    </ul> 
    {{ $posts->links() }}
</x-app-layout>