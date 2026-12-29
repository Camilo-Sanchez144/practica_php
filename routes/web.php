<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Models\Post;

/* Route::get('/', [HomeController::class, 'index']);
Route::get('/posts/{post}', [PostController::class, 'show'])
    ->name('posts.show');
Route::get('/posts', [PostController::class, 'index'])
    ->name('posts.index');
Route::get('/posts/create', [PostController::class, 'create'])
    ->name('posts.create');
Route::post('/posts', [PostController::class, 'store'])
    ->name('posts.store');
Route::get('/posts/{posts}/edit', [PostController::class, 'edit'])
    ->name('posts.edit');
Route::put('/posts/{post}', [PostController::class, 'update'])
    ->name('posts.update');
Route::delete('/posts/{post}', [PostController::class, 'destroy'])
    ->name('posts.destroy'); */
Route::resource('posts', PostController::class);
/* Route::get('/prueba', function(){
//  crear registro
    
    $post = new Post;
    $post->title = 'TITULO DE PRUEBA 1';
    $post->content = 'CONTENIDO DE PRUEBA 1';
    $post->category ='CATEGORIA DE PRUEBA 1';
    $post->save();
    return $post; 
 
   
    $post = Post::find(4);
    return $post; 


    Actualizar un registro
    $post = Post::where('title', 'Titulo de prueba 1')
                ->first();
    $post->category = 'Desarrollo web';
    $post->save();
    return $post; 

  Listar Posts
    $posts = Post::where('id','<=','2')
                    ->get()
                    ->take(2)
                    ->select('id','title', 'content','category');
    return $posts;
 

  Eliminar Post
    $post = Post::find(1);
    $post->delete();
    return 'Eliminado correctamente';
}); */

Route::get('/prueba',function(){
    $post = Post::find(1);

    return $post->published_at->date_format('d/m/Y');
});
