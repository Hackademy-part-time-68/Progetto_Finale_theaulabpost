<x-layout title="{{ $title }}">
    <div class="container mt-5">
        <h1>{{ $title }}</h1>
        
        <div class="row mt-4">
            @forelse($articles as $article)
                <div class="col-lg-4 mb-4">
                    <div class="card shadow">
                        <div class="card-body">
                            <div>
                                <span class="badge" style="background-color: #ffeb3b; color: black;">{{ $article->category }}</span>
                                @if($article->fact_checked)
                                    <span class="badge bg-success ms-1">✓ Verificato</span>
                                @endif
                            </div>
                            <h5 class="card-title mt-2">{{ $article->title }}</h5>
                            <p class="card-text">{{ $article->description }}</p>
                            <a href="{{ route('articoli.show', $article->id) }}" class="btn" style="background-color: #ffeb3b; color: black;">Leggi di più</a>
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
