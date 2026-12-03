<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Http\Requests\ArticleRequest;
// use Illuminate\Support\Facades\Storage; 

// Nota: il salvataggio usa store('img', 'public') perché con Laravel 13 la sintassi
// store('public/img') non memorizza correttamente l'immagine.
// In update() e destroy() ho lasciato commentato un blocco con Storage::disk('public')->delete(),
// che serve a cancellare dal disco l'immagine vecchia quando un articolo viene modificato
// o eliminato, così non restano file inutilizzati in storage. L'immagine di default
// (img/default.jpg) non viene mai cancellata, perché è condivisa da tutti gli articoli
// senza foto. 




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
            'body' => $request->body,
        ];

        if ($request->file('img')) {
            $data['img'] = $request->file('img')->store('img', 'public');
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
            'body' => $request->body,
        ];

        if ($request->file('img')) {
            // if ($article->img !== 'img/default.jpg') {
            //     Storage::disk('public')->delete($article->img);
            // }
            $data['img'] = $request->file('img')->store('img', 'public');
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