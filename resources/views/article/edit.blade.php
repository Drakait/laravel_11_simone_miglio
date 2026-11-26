<x-layout>
    <div class="container">
        <h1 class="text-center my-5">Modifica articolo</h1>
    </div>

    <x-display-errors />

    <div class="container">
        <div class="row justify-content-center my-5">
            <div class="col-12 col-md-8 col-lg-6">
                <form class="glass-form p-4" action="{{ route('article.update', compact('article')) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="title" class="form-label">Titolo</label>
                        <input name="title" type="text" class="form-control" id="title" value="{{ old('title', $article->title) }}">
                    </div>
                    <div class="mb-3">
                        <label for="subtitle" class="form-label">Sottotitolo</label>
                        <input name="subtitle" type="text" class="form-control" id="subtitle" value="{{ old('subtitle', $article->subtitle) }}">
                    </div>
                    <div class="mb-3">
                        <label for="author" class="form-label">Autore</label>
                        <input name="author" type="text" class="form-control" id="author" value="{{ old('author', $article->author) }}">
                    </div>
                    <div class="mb-3">
                        <label for="body" class="form-label">Testo</label>
                        <textarea name="body" id="body" cols="30" rows="8" class="form-control">{{ old('body', $article->body) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Immagine attuale</label>
                        <img src="{{ asset('storage/' . $article->img) }}" class="img-fluid rounded-4 d-block mb-2" alt="{{ $article->title }}">
                        <label for="img" class="form-label">Cambia immagine (facoltativo)</label>
                        <input name="img" type="file" class="form-control" id="img">
                    </div>
                    <button type="submit" class="btn glass-btn">Salva modifiche</button>
                </form>
            </div>
        </div>
    </div>
</x-layout>