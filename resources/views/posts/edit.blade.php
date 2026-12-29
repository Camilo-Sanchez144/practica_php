<h1>Formulario para crear un post</h1>
<form action="/posts/{{$post->id}}" method="POST">
    @csrf
    @method('PUT')
    
    <label for="">
        Titulo
        <input type="text" name="title" value="{{$post->title}}">
    </label>
    <br>
    <br>
    <label for="">
        Categoria
        <input type="text" name="category" value="{{$post->category}}">
    </label>
    <br>
    <br>
    <label for="">
        Contenido
        <textarea name="content" >{{$post->title}}</textarea>
    </label>
    <br>
    <br>
    <button>Actualizar Post</button>
</form>