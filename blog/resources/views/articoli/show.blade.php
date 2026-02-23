<x-layout title="{{ $title }}">
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        @php($categoryName = $article->category->name ?? $article->category)
                        <a href="{{ route('articoli.index', ['category' => $categoryName]) }}" class="badge text-decoration-none" style="background-color: #ffeb3b; color: black;">{{ $categoryName }}</a>
                        @if($article->fact_checked)
                            <span class="badge bg-success ms-2">✓ Verificato</span>
                        @endif
                    </div>
                    @auth
                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#reportModal">
                            🚩 Segnala
                        </button>
                    @endauth
                </div>
                
                <h1>{{ $article->title }}</h1>
                <p class="text-muted">
                    Pubblicato il {{ $article->created_at->format('d/m/Y') }} · di {{ $article->user->name ?? 'Anonimo' }} · {{ $article->reading_time }} min di lettura
                </p>
                
                <hr>
                
                @if($article->image)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="img-fluid rounded shadow">
                    </div>
                @endif
                
                <div class="article-description mb-4">
                    <strong>{{ $article->description }}</strong>
                </div>
                
                <div class="article-body">
                    {!! nl2br(e($article->body)) !!}
                </div>
                
                <hr class="mt-5">
                
                <a href="{{ route('articoli.index') }}" class="btn btn-secondary">← Torna agli articoli</a>
            </div>
        </div>
    </div>
    
    @auth
    <!-- Modal Segnalazione -->
    <div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('report.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="article_id" value="{{ $article->id }}">
                    
                    <div class="modal-header">
                        <h5 class="modal-title" id="reportModalLabel">Segnala articolo</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="reason" class="form-label">Motivo della segnalazione</label>
                            <select name="reason" id="reason" class="form-select" required>
                                <option value="">Seleziona un motivo</option>
                                <option value="Informazioni false">Informazioni false</option>
                                <option value="Contenuto inappropriato">Contenuto inappropriato</option>
                                <option value="Spam">Spam</option>
                                <option value="Violazione copyright">Violazione copyright</option>
                                <option value="Altro">Altro</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="details" class="form-label">Dettagli (opzionale)</label>
                            <textarea name="details" id="details" class="form-control" rows="3" maxlength="1000" placeholder="Fornisci maggiori dettagli sulla segnalazione..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                        <button type="submit" class="btn btn-danger">Invia segnalazione</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endauth
</x-layout>
