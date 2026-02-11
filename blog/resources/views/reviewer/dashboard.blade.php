<x-layout title="{{ $title }}">
    <div class="container mt-5">
        <h1>{{ $title }}</h1>

        @if(session('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endif

        <div class="mt-4">
            <h3>Articoli in revisione ({{ $pendingArticles->count() }})</h3>

            @forelse($pendingArticles as $article)
                <div class="card mb-3 shadow">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <span class="badge bg-warning text-dark">{{ $article->category->name ?? $article->category }}</span>
                                <h5 class="mt-2">{{ $article->title }}</h5>
                                <p class="text-muted">{{ $article->description }}</p>
                                <small class="text-muted">Creato da {{ $article->user->name ?? 'Utente' }} il {{ $article->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            <div class="col-md-4 d-flex align-items-center justify-content-end gap-2">
                                <a href="{{ route('articoli.show', $article->id) }}" class="btn btn-outline-secondary">Apri articolo</a>
                                <form action="{{ route('articoli.destroy', $article->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Eliminare definitivamente questo articolo?')">🗑️ Elimina</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">Nessun articolo in revisione.</p>
            @endforelse
        </div>
    </div>
</x-layout>