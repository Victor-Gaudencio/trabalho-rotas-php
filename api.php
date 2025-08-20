<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Author;
use App\Models\Book;


// TODO: Implementar suas rotas aqui

/*
 * 📋 Rotas esperadas após implementação:
 * 
 * Autores:
 * GET    /api/authors          - Listar autores (index)
 * POST   /api/authors          - Criar autor (store) 
 * GET    /api/authors/{id}     - Buscar autor (show)
 * PUT    /api/authors/{id}     - Atualizar autor (update)
 * DELETE /api/authors/{id}     - Excluir autor (destroy)
 * GET    /api/authors/{id}/books - Livros do autor (books)
 *
 * 📋 Rotas esperadas após implementação:
 * Livros:
 * GET    /api/books            - Listar livros (index)
 * POST   /api/books            - Criar livro (store)
 * GET    /api/books/{id}       - Buscar livro (show) 
 * PUT    /api/books/{id}       - Atualizar livro (update)
 * DELETE /api/books/{id}       - Excluir livro (destroy)
 */



Route::get('/authors', function() {
    return Author::all();
});    

Route::post('/authors', function(Request $request) {
    $data = $request->validate([
        'nome' => ['required', 'string', 'max:255'],
        'bio'  => ['required', 'string', 'max:255']
    ]);    

    $author = new Author();
    $author->nome = $data['nome'];
    $author->bio = $data['bio'];
    $author->save();

    return response()->json($author, 201);


});    

Route::get('/authors/{id}', function($id) {
    return Author::findOrFail($id);
});    

Route::match (['put', 'patch'] , '/authors/{id}', function(Request $request ,$id) {
    $author = Author::findOrFail($id);

    $data = $request->validate([
        'nome' => ['sometimes', 'string', 'max:255'],
        'bio'  => ['sometimes', 'string', 'max:255']
    ]);    

    if (array_key_exists('nome', $data)){
        $author->nome   = $data['nome'];

    }    
    if (array_key_exists('bio', $data)){
        $author->bio    = $data['bio'];
    }    

    $author->save();
    return response()->json($author);



});    

Route::delete('/authors/{id}', function($id) {
  $author = Author::with('books')->findOrFail($id);

    if ($author->books()->count() > 0) {
        return response()->json([
            'error' => 'Não é possível excluir este autor, pois ele possui livros cadastrados.'
        ], 400);
    }

    $author->delete();
    return response()->json(null, 204);
});    

Route::get('/authors/{id}/books', function($id) {
    $author = Author::with('books')->findOrFail($id);
    return response()->json($author->books);
});    



Route::get('/books', function() {
    return Book::all();
});

Route::post('/books', function(Request $request) {
    $data = $request->validate([
        'titulo'          => ['required', 'string', 'max:255'],
        'autor_id'        => ['required', 'integer'],
        'ano_publicacao'  => ['required', 'integer'],
        'paginas'         => ['required', 'integer'],
        'genero'          => ['required', 'string', 'max:255'],
    ]);

    $book = Book::create($data);
    return response()->json($book, 201);
});

Route::get('/books/{id}', function($id) {
    return Book::findOrFail($id);
});

Route::match(['put', 'patch'], '/books/{id}', function(Request $request, $id) {
    $book = Book::findOrFail($id);

    $data = $request->validate([
        'titulo'          => ['sometimes', 'string', 'max:255'],
        'autor_id'        => ['sometimes', 'integer'],
        'ano_publicacao'  => ['sometimes', 'integer'],
        'paginas'         => ['sometimes', 'integer'],
        'genero'          => ['sometimes', 'string', 'max:255'],
    ]);

    $book->fill($data);
    $book->save();

    return response()->json($book);
});

Route::delete('/books/{id}', function($id) {
    $book = Book::findOrFail($id);
    $book->delete();
    return response()->json(null, 204);
});







