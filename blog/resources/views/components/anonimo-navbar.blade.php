<nav class="shadow-sm" style="background-color: #ffeb3b;">
    <div class="container-fluid px-4 py-3">
        <!-- Prima riga: Logo, Link, Ricerca, User Menu -->
        <div class="d-flex justify-content-between align-items-center">
            <!-- Logo -->
            <a href="{{ route('welcome') }}" class="text-dark text-decoration-none">
                <x-logo style="width: 180px; height: 45px;" />
            </a>
            
            <!-- Link di navigazione -->
            <div class="d-flex align-items-center gap-4">
                <a href="{{ route('articoli.index') }}" class="text-dark text-decoration-none fw-bold">Articoli</a>
                <a href="{{ route('contacts') }}" class="text-dark text-decoration-none fw-bold">Contatti</a>
                <a href="{{ route('chi_siamo') }}" class="text-dark text-decoration-none fw-bold">Chi Siamo</a>
            </div>
            
            <!-- Barra di ricerca -->
            <form action="{{ route('articoli.index') }}" method="GET" style="width: 350px;">
                <div class="input-group">
                    <input type="text" 
                           name="search" 
                           class="form-control border-0 shadow-sm" 
                           placeholder="Cerca articoli..." 
                           value="{{ request('search') }}"
                           style="border-radius: 25px 0 0 25px; padding: 10px 20px; font-size: 14px;">
                    <button type="submit" 
                            class="btn border-0 shadow-sm" 
                            style="background-color: #fff; border-radius: 0 25px 25px 0; padding: 0 15px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                        </svg>
                    </button>
                </div>
            </form>
            
            <!-- Menu utente -->
            <div class="d-flex align-items-center gap-3">
                @auth
                    @if(Auth::user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="text-dark text-decoration-none fw-bold">Admin</a>
                    @endif
                    <a href="{{ route('articoli.create') }}" class="text-dark text-decoration-none fw-bold">Crea</a>
                    
                    <div class="dropdown">
                        <a href="#" class="text-dark text-decoration-none fw-bold dropdown-toggle" id="accountDropdown" data-bs-toggle="dropdown">
                            Account
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountDropdown">
                            <li><a class="dropdown-item" href="{{ route('account') }}">Profilo</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li class="dropdown-header">I miei articoli</li>
                            @php
                                $userArticles = Auth::user()->articles;
                            @endphp
                            @forelse($userArticles as $article)
                                <li class="dropdown-item d-flex justify-content-between align-items-center">
                                    <a href="{{ route('articoli.show', $article->id) }}" class="text-dark text-decoration-none flex-grow-1">
                                        {{ Str::limit($article->title, 25) }}
                                    </a>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('articoli.edit', $article->id) }}" class="btn btn-sm btn-warning" style="font-size: 0.75rem; padding: 2px 6px;">✏️</a>
                                        <form action="{{ route('articoli.destroy', $article->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Sei sicuro?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" style="font-size: 0.75rem; padding: 2px 6px;">🗑️</button>
                                        </form>
                                    </div>
                                </li>
                            @empty
                                <li class="dropdown-item text-muted">Nessun articolo</li>
                            @endforelse
                        </ul>
                    </div>
                    
                    <form action="/logout" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-link text-dark text-decoration-none fw-bold p-0">Logout</button>
                    </form>
                @else
                    <a href="{{ route('register') }}" class="text-dark text-decoration-none fw-bold">Registrati</a>
                    <a href="{{ route('login') }}" class="text-dark text-decoration-none fw-bold">Login</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
        </div>
    </div>
</nav>


   
   
   
   
   
   
    