<x-layout title="{{ $title }}">
    <div class="container mt-5">
        <h1 class="text-center mb-5">{{ $title }}</h1>
        
        <div class="row {{ $articles->count() === 1 ? 'justify-content-center' : '' }}">
            @foreach($articles as $article)
                <div class="{{ $articles->count() === 1 ? 'col-md-6 col-lg-5' : 'col-md-6 col-lg-4' }} mb-4 d-flex">
                    <div class="card h-100 w-100 shadow-sm home-article-card">
                        <div class="card-img-wrapper">
                            @if($article->image)
                                <img src="{{ Storage::url($article->image) }}" class="card-img-top" alt="{{ $article->title }}">
                            @else
                                <div class="card-img-placeholder"></div>
                            @endif
                        </div>
                        <div class="card-body d-flex flex-column">
                            @php($categoryName = $article->category->name ?? $article->category)
                            <div class="home-card-meta">
                                <a href="{{ route('articoli.index', ['category' => $categoryName]) }}" class="badge mb-2 text-decoration-none" style="background-color: #ffeb3b; color: black; width: fit-content;">{{ $categoryName }}</a>
                                <small class="text-muted mb-2">di {{ $article->user->name ?? 'Anonimo' }}</small>
                            </div>
                            <h5 class="card-title">{{ $article->title }}</h5>
                            <p class="card-text">{{ $article->description ?: 'Nessuna descrizione disponibile.' }}</p>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <a href="{{ route('articoli.show', $article->id) }}" class="btn btn-sm" style="background-color: #ffeb3b; color: black;">Leggi di più</a>
                                <small class="text-secondary">{{ $article->reading_time }} min di lettura</small>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layout>