<x-layout title="{{ $title }}">
    <div class="container mt-5">
        @if(session('success'))
            <div class="alert alert-info">{{ session('success') }}</div>
        @endif
        <h1>{{ $title }}</h1>
        
        <div class="row mt-4 {{ $articles->count() === 1 ? 'justify-content-center' : '' }}">
            @forelse($articles as $article)
                <div class="{{ $articles->count() === 1 ? 'col-md-6 col-lg-5' : 'col-md-6 col-lg-4' }} mb-4 d-flex">
                    <div class="card shadow w-100 h-100 d-flex flex-column">
                        @if($article->image)
                            <img src="{{ Storage::url($article->image) }}" class="card-img-top" alt="{{ $article->title }}" style="height: 200px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <div>
                                @php($categoryName = $article->category->name ?? $article->category)
                                <a href="{{ route('articoli.index', ['category' => $categoryName]) }}" class="badge text-decoration-none" style="background-color: #ffeb3b; color: black;">{{ $categoryName }}</a>
                                @if($article->fact_checked)
                                    <span class="badge bg-success ms-1">✓ Verificato</span>
                                @endif
                            </div>
                            <h5 class="card-title mt-2">{{ $article->title }}</h5>
                            <small class="text-muted">di {{ $article->user->name ?? 'Anonimo' }}</small>
                            <p class="card-text">{{ $article->description }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <a href="{{ route('articoli.show', $article->id) }}" class="btn" style="background-color: #ffeb3b; color: black;">Leggi di più</a>
                                <small class="text-secondary">{{ $article->reading_time }} min di lettura</small>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-muted">Nessun articolo disponibile al momento.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-layout>
