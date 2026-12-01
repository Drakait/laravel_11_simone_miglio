<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Http\Requests\ArticleRequest;
// use Illuminate\Support\Facades\Storage; 

// Nota: ho impostato FILESYSTEM_DISK=public nel .env, perché con Laravel 13 il disco
// predefinito è privato e il comando visto a lezione, store('public/img'), non rendeva
// le immagini raggiungibili dal browser.
// In update() e destroy() ho lasciato commentato un blocco con Storage::disk('public')->delete(),
// che a lezione non abbiamo visto. Serve a cancellare dal disco l'immagine vecchia quando un
// articolo viene modificato o eliminato, così non restano file inutilizzati in storage.
// L'immagine di default (img/default.jpg) non viene mai cancellata, perché è condivisa da
// tutti gli articoli senza foto. Per riattivarlo basta togliere i commenti ai blocchi e
// all'use di Storage in cima al file.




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