<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Http\Requests\ArticleRequest;
// use Illuminate\Support\Facades\Storage; 

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::all();
        return view('article.index', compact('articles'));
    }

    public function create()
    {
        return view('article.create');
    }

    public function store(ArticleRequest $request)
    {
        $data = [
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'author' => $request->author,
            'body' => $request->body,
        ];

        if ($request->file('img')) {
            $data['img'] = $request->file('img')->store('public/img');
        }

        Article::create($data);

        return redirect()->back()->with('message', 'Articolo creato con successo!');
    }

    public function show(Article $article)
    {
        return view('article.show', compact('article'));
    }

    public function edit(Article $article)
    {
        return view('article.edit', compact('article'));
    }

    public function update(ArticleRequest $request, Article $article)
    {
        $data = [
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'author' => $request->author,
            'body' => $request->body,
        ];

        if ($request->file('img')) {
            // if ($article->img !== 'img/default.jpg') {
            //     Storage::disk('public')->delete($article->img);
            // }
            $data['img'] = $request->file('img')->store('public/img');
        }

        $article->update($data);

        return redirect()->route('article.show', compact('article'))->with('message', 'Articolo modificato con successo!');
    }

    public function destroy(Article $article)
    {
        // if ($article->img !== 'img/default.jpg') {
        //     Storage::disk('public')->delete($article->img);
        // }

        $article->delete();

        return redirect()->route('article.index')->with('message', 'Articolo eliminato con successo!');
    }
}