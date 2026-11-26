<div class="card h-100 glass overflow-hidden">
    <img src="{{ asset('storage/' . $article->img) }}" class="card-img-top card-cover" alt="{{ $article->title }}">
    <div class="card-body d-flex flex-column">
        <h5 class="card-title">{{ $article->title }}</h5>
        <h6 class="card-subtitle mb-2 text-body-secondary">{{ $article->subtitle }}</h6>
        <p class="card-text">di {{ $article->author }}</p>
        <a href="{{ route('article.show', compact('article')) }}" class="btn glass-btn mt-auto align-self-start">Leggi di più</a>
    </div>
</div>