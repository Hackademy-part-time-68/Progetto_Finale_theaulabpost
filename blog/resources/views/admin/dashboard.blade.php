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
                                <form action="{{ route('articoli.destroy', $article->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Eliminare definitivamente questo articolo?')">🗑️ Elimina</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">Nessun articolo approvato.</p>
            @endforelse
        </div>

        <!-- Candidature Lavora con noi -->
        <div class="mt-5">
            <h3>Candidature ({{ $jobApplications->count() }})</h3>
            <p class="text-muted">Assegna un ruolo tra admin, writer o revisionatore</p>

            @forelse($jobApplications as $application)
                <div class="card mb-3 shadow">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h5 class="mb-1">{{ $application->name }}</h5>
                                <p class="mb-1"><strong>Email:</strong> {{ $application->email }}</p>
                                <p class="mb-2"><strong>Messaggio:</strong> {{ $application->message }}</p>
                                @if($application->cv_path)
                                    <a href="{{ Storage::url($application->cv_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Scarica CV</a>
                                @endif
                                <div class="mt-2">
                                    <small class="text-muted">Inviata il {{ $application->created_at->format('d/m/Y H:i') }}</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <form action="{{ route('admin.job-applications.assign-role', $application->id) }}" method="POST">
                                    @csrf
                                    <label class="form-label">Ruolo</label>
                                    <select name="assigned_role" class="form-select mb-2">
                                        <option value="">Non assegnato</option>
                                        <option value="admin" @selected($application->assigned_role === 'admin')>Admin</option>
                                        <option value="writer" @selected($application->assigned_role === 'writer')>Writer</option>
                                        <option value="revisionatore" @selected($application->assigned_role === 'revisionatore')>Revisionatore</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary w-100">Salva ruolo</button>
                                </form>
                                <form action="{{ route('admin.job-applications.reject', $application->id) }}" method="POST" class="mt-2">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Scartare questa candidatura?')">Scarta candidatura</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">Nessuna candidatura ricevuta.</p>
            @endforelse
        </div>

        <!-- Gestione categorie -->
        <div class="mt-5">
            <h3>Categorie</h3>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="row g-2 align-items-center mb-3">
                @csrf
                <div class="col-md-6">
                    <input type="text" name="name" class="form-control" placeholder="Nuova categoria" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">Aggiungi</button>
                </div>
            </form>

            @forelse($categories as $category)
                <div class="d-flex align-items-center gap-2 mb-2">
                    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="d-flex align-items-center gap-2 flex-grow-1">
                        @csrf
                        @method('PUT')
                        <input type="text" name="name" value="{{ $category->name }}" class="form-control" required>
                        <button type="submit" class="btn btn-outline-primary">Salva</button>
                    </form>
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Eliminare questa categoria?')">Elimina</button>
                    </form>
                </div>
            @empty
                <p class="text-muted">Nessuna categoria disponibile.</p>
            @endforelse
        </div>

        <!-- Gestione tag -->
        <div class="mt-5">
            <h3>Tag</h3>
            <form action="{{ route('admin.tags.store') }}" method="POST" class="row g-2 align-items-center mb-3">
                @csrf
                <div class="col-md-6">
                    <input type="text" name="name" class="form-control" placeholder="Nuovo tag" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">Aggiungi</button>
                </div>
            </form>

            @forelse($tags as $tag)
                <div class="d-flex align-items-center gap-2 mb-2">
                    <form action="{{ route('admin.tags.update', $tag->id) }}" method="POST" class="d-flex align-items-center gap-2 flex-grow-1">
                        @csrf
                        @method('PUT')
                        <input type="text" name="name" value="{{ $tag->name }}" class="form-control" required>
                        <button type="submit" class="btn btn-outline-primary">Salva</button>
                    </form>
                    <form action="{{ route('admin.tags.destroy', $tag->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Eliminare questo tag?')">Elimina</button>
                    </form>
                </div>
            @empty
                <p class="text-muted">Nessun tag disponibile.</p>
            @endforelse
        </div>
    </div>
</x-layout>
