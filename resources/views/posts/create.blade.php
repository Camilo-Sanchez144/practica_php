<h1>Formulario para crear un post</h1>
<form action="/posts" method="POST">
    @csrf
    <label for="">
        Titulo
        <input type="text" name="title">
    </label>
    <br>
    <br>
    <label for="">
        Categoria
        <input type="text" name="category">
    </label>
    <br>
    <br>
    <label for="">
        Contenido
        <textarea name="content"></textarea>
    </label>
    <br>
    <br>
    <label for="">
        Slug
        <textarea name="slug"></textarea>
    </label>
    <br>
    <br>
    <button>Crear</button>
</form>