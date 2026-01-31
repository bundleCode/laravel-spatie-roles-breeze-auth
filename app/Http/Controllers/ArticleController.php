<?php
namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Middleware\PermissionMiddleware;

class ArticleController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(PermissionMiddleware::using('view articles'), only: ['index']),
            new Middleware(PermissionMiddleware::using('create articles'), only: ['create', 'store']),
            new Middleware(PermissionMiddleware::using('edit articles'), only: ['edit', 'update']),
            new Middleware(PermissionMiddleware::using('delete articles'), only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the articles.
     */
    public function index()
    {
        $articles = Article::latest()->paginate(10);
        return view('articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new article.
     */
    public function create()
    {
        return view('articles.create');
    }

    /**
     * Store a newly created article in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title'   => 'required|string|min:4|max:255',
            'author'  => 'required|string|min:4|max:255',
            'content' => 'nullable|string',
        ]);
        Article::create($validatedData);
        return redirect()->route('articles.index')->with('success', 'Article created successfully');
    }

    /**
     * Show the form for editing the specified article.
     */
    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }

    /**
     * Update the specified article in storage.
     */
    public function update(Request $request, Article $article)
    {
        $validatedData = $request->validate([
            'title'   => 'required|string|min:4|max:255',
            'author'  => 'required|string|min:4|max:255',
            'content' => 'nullable|string',
        ]);
        $article->update($validatedData);
        return redirect()->route('articles.index')->with('success', 'Article updated successfully');
    }

    /**
     * Remove the specified article from storage.
     */
    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->route('articles.index')->with('success', 'Article deleted successfully');
    }
}
