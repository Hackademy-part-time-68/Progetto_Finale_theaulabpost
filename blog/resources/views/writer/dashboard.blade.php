<x-layout title="{{ $title }}">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center">
            <h1>{{ $title }}</h1>
            <a href="{{ route('articoli.create') }}" class="btn text-dark" style="background-color: #ffeb3b;">Nuovo articolo</a>
        </div>

        <div class="mt-4">
            <h3>I tuoi articoli ({{ $articles->count() }})</h3>

            @forelse($articles as $article)
                <div class="card mb-3 shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1">{{ $article->title }}</h5>
                                <small class="text-muted">Creato il {{ $article->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                @if($article->approved)
                                    <span class="badge bg-success">Pubblicato</span>
                                @else
                                    <span class="badge bg-warning text-dark">In revisione</span>
                                @endif
                                <a href="{{ route('articoli.edit', $article->id) }}" class="btn btn-sm btn-outline-secondary">Modifica</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">Non hai ancora creato articoli.</p>
            @endforelse
        </div>
    </div>
</x-layout>