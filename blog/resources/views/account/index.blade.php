<x-layout title="{{ $title }}">
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h1>{{ $title }}</h1>
                
                <div class="card mt-4 p-4 shadow" style="background-color: #ffeb3b;">
                    <h4 class="text-dark">Informazioni Profilo</h4>
                    <hr>
                    
                    <div class="mb-3">
                        <strong>Nome:</strong> {{ Auth::user()->name }}
                    </div>
                    
                    <div class="mb-3">
                        <strong>Email:</strong> {{ Auth::user()->email }}
                    </div>
                    
                    <div class="mb-3">
                        <strong>Membro dal:</strong> {{ Auth::user()->created_at->format('d/m/Y') }}
                    </div>
                </div>
                
                <div class="mt-4">
                    <form action="/logout" method="POST">
                        @csrf
                        <button type="submit" class="btn" style="background-color: #dc3545; color: white;">Esci dall'account</button>
                    </form>
                </div>

                <div class="mt-5">
                    <h4>Stato dei tuoi annunci</h4>

                    @forelse($articles as $article)
                        <div class="card mb-2">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $article->title }}</strong>
                                    <div class="small text-muted">Creato il {{ $article->created_at->format('d/m/Y H:i') }}</div>
                                </div>
                                <div>
                                    @if($article->approved)
                                        <span class="badge bg-success">Pubblicato</span>
                                    @else
                                        <span class="badge bg-warning text-dark">In revisione</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">Non hai ancora creato annunci.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layout>
