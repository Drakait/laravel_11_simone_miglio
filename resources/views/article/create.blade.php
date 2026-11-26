<x-layout>
    <div class="container">
        <h1 class="text-center my-5">Crea un articolo</h1>
    </div>

    <x-display-errors />

    <div class="container">
        <div class="row justify-content-center my-5">
            <div class="col-12 col-md-8 col-lg-6">
                <form class="glass-form p-4" action="{{ route('article.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="title" class="form-label">Titolo</label>
                        <input name="title" type="text" class="form-control" id="title" value="{{ old('title') }}">
                    </div>
                    <div class="mb-3">
                        <label for="subtitle" class="form-label">Sottotitolo</label>
                        <input name="subtitle" type="text" class="form-control" id="subtitle" value="{{ old('subtitle') }}">
                    </div>
                    <div class="mb-3">
                        <label for="author" class="form-label">Autore</label>
                        <input name="author" type="text" class="form-control" id="author" value="{{ old('author') }}">
                    </div>
                    <div class="mb-3">
                        <label for="body" class="form-label">Testo</label>
                        <textarea name="body" id="body" cols="30" rows="8" class="form-control">{{ old('body') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="img" class="form-label">Immagine</label>
                        <input name="img" type="file" class="form-control" id="img">
                    </div>
                    <button type="submit" class="btn glass-btn">Crea articolo</button>
                </form>
            </div>
        </div>
    </div>
</x-layout>