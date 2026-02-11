<x-layout title="{{ $title }}">
    <div class="container mt-5">
        <h1>{{ $title }}</h1>
        
        @if(session('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endif
        
        <!-- Articoli in attesa di approvazione -->
        <div class="mt-4">
            <h3>Articoli in attesa di approvazione ({{ $pendingArticles->count() }})</h3>
            
            @forelse($pendingArticles as $article)
                <div class="card mb-3 shadow">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <span class="badge bg-warning text-dark">{{ $article->category }}</span>
                                <h5 class="mt-2">{{ $article->title }}</h5>
                                <p class="text-muted">{{ $article->description }}</p>
                                <small class="text-muted">Creato il {{ $article->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            <div class="col-md-4 d-flex align-items-center justify-content-end gap-2">
                                <form action="{{ route('admin.approve', $article->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success">✓ Approva</button>
                                </form>
                                <form action="{{ route('admin.reject', $article->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Sei sicuro di voler rifiutare questo articolo?')">✗ Rifiuta</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">Nessun articolo in attesa di approvazione.</p>
            @endforelse
        </div>
        
        <!-- Segnalazioni -->
        <div class="mt-5">
            <h3>Segnalazioni ({{ $reports->count() }})</h3>
            
            @forelse($reports as $report)
                <div class="card mb-3 shadow border-danger">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h5>Articolo: <a href="{{ route('articoli.show', $report->article->id) }}" target="_blank">{{ $report->article->title }}</a></h5>
                                <p><strong>Motivo:</strong> {{ $report->reason }}</p>
                                @if($report->details)
                                    <p><strong>Dettagli:</strong> {{ $report->details }}</p>
                                @endif
                                <small class="text-muted">
                                    Segnalato da {{ $report->user->name }} il {{ $report->created_at->format('d/m/Y H:i') }}
                                </small>
                            </div>
                            <div class="col-md-4 d-flex flex-column align-items-end justify-content-center gap-2">
                                <form action="{{ route('admin.factcheck', $report->article->id) }}" method="POST" class="w-100">
                                    @csrf
                                    <button type="submit" class="btn btn-{{ $report->article->fact_checked ? 'warning' : 'success' }} w-100">
                                        {{ $report->article->fact_checked ? '✗ Rimuovi verifica' : '✓ Marca come verificato' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.resolve', $report->id) }}" method="POST" class="w-100">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary w-100">Risolvi segnalazione</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">Nessuna segnalazione pendente.</p>
            @endforelse
        </div>
        
        <!-- Gestione fact-checking articoli approvati -->
        <div class="mt-5">
            <h3>Gestione fact-checking</h3>
            <p class="text-muted">Articoli approvati e il loro stato di verifica</p>
            
            @php
                $approvedArticles = \App\Models\Article::where('approved', true)->latest()->get();
            @endphp
            
            @forelse($approvedArticles as $article)
                <div class="card mb-2">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h6>{{ $article->title }}</h6>
                                <small class="text-muted">{{ $article->category }}</small>
                                @if($article->fact_checked)
                                    <span class="badge bg-success ms-2">✓ Verificato</span>
                                @endif
                            </div>
                            <div class="col-md-4 text-end">
                                <form action="{{ route('admin.factcheck', $article->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-{{ $article->fact_checked ? 'warning' : 'success' }}">
                                        {{ $article->fact_checked ? 'Rimuovi verifica' : 'Marca verificato' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">Nessun articolo approvato.</p>
            @endforelse
        </div>
    </div>
</x-layout>
