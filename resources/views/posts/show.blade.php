@extends('layouts.app')
@section('title', 'Laravel')
@section('content')
<body>
    <header></header>
    <h1 class="text-3xl font-bold underline">Vista show {{ $post }}</h1>
    <x-alert2 type="Info" class="underline">
        <x-slot name="title">
            Titulo de la alerta
        </x-slot>
        Contenido del alert
    </x-alert2>
    <footer></footer>
</body>
@endsection

