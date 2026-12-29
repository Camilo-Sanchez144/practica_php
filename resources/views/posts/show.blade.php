@extends('layouts.app')
@section('title', 'Laravel')
@section('content')
<body>
    <a href="/posts">Volver a post</a>
    <header></header>
{{--     <h1 class="text-3xl font-bold underline">Vista show {{ $post }}</h1>
    <x-alert2 type="Info" class="underline">
        <x-slot name="title">
            Titulo de la alerta
        </x-slot>
        Contenido del alert
    </x-alert2> --}}
    <h1>Titulo: {{$post->title}}</h1>
    <p>
        <b>Categoria</b> {{$post->category}}
    </p>
    <p>
        {{$post->content}}
    </p>
    <br>
<div class="flex items-center gap-3 mt-4">
    <a href="/posts/{{ $post->id }}/edit"
       class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 transition">
        Editar post
    </a>

    <form action="/posts/{{ $post->id }}" method="POST"
          onsubmit="return confirm('¿Seguro que quieres eliminar este post?')">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-medium hover:bg-red-700 transition cursor-pointer">
            Eliminar post
        </button>
    </form>
</div>
    <footer></footer>
</body>
@endsection

