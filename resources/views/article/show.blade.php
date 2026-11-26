<x-layout>
    <div class="container">
        <div class="row justify-content-center my-5">
            <div class="col-12 col-lg-8">
                <div class="glass overflow-hidden">
                    <img src="{{ asset('storage/' . $article->img) }}" class="show-cover" alt="{{ $article->title }}">
                    <div class="p-4">
                        <h1>{{ $article->title }}</h1>
                        <h4 class="text-body-secondary">{{ $article->subtitle }}</h4>
                        <p class="text-body-secondary">di {{ $article->author }} · {{ $article->created_at->format('d/m/Y') }}</p>
                        <p>{{ $article->body }}</p>

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <a href="{{ route('article.index') }}" class="btn glass-btn">Torna agli articoli</a>

                            @auth
                                <a href="{{ route('article.edit', compact('article')) }}" class="btn glass-btn">Modifica</a>
                                <form action="{{ route('article.destroy', compact('article')) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn glass-btn glass-btn-danger">Elimina</button>
                                </form>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>