<x-layout title="{{ $title }}">
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h1>{{ $title }}</h1>
                
                <form action="{{ route('articoli.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="mt-4">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Titolo</label>
                        <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $article->title) }}" maxlength="150">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="category" class="form-label">Categoria</label>
                        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror">
                            <option value="">Seleziona una categoria</option>
                            <option value="Articolo" {{ old('category', $article->category) == 'Articolo' ? 'selected' : '' }}>Articolo</option>
                            <option value="Elettronica" {{ old('category', $article->category) == 'Elettronica' ? 'selected' : '' }}>Elettronica</option>
                            <option value="Auto" {{ old('category', $article->category) == 'Auto' ? 'selected' : '' }}>Auto</option>
                            <option value="Musica" {{ old('category', $article->category) == 'Musica' ? 'selected' : '' }}>Musica</option>
                            <option value="Abbigliamento" {{ old('category', $article->category) == 'Abbigliamento' ? 'selected' : '' }}>Abbigliamento</option>
                            <option value="Collezionismo" {{ old('category', $article->category) == 'Collezionismo' ? 'selected' : '' }}>Collezionismo</option>
                            <option value="News" {{ old('category', $article->category) == 'News' ? 'selected' : '' }}>News</option>
                            <option value="Servizi" {{ old('category', $article->category) == 'Servizi' ? 'selected' : '' }}>Servizi</option>
                            <option value="Console e videogiochi" {{ old('category', $article->category) == 'Console e videogiochi' ? 'selected' : '' }}>Console e videogiochi</option>
                            <option value="Telefonia" {{ old('category', $article->category) == 'Telefonia' ? 'selected' : '' }}>Telefonia</option>
                            <option value="Altro" {{ old('category', $article->category) == 'Altro' ? 'selected' : '' }}>Altro</option>
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Descrizione breve</label>
                        <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="3" maxlength="255">{{ old('description', $article->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Immagine</label>
                        @if($article->image)
                            <div class="mb-2">
                                <img src="{{ Storage::url($article->image) }}" alt="Immagine corrente" class="img-thumbnail" style="max-width: 200px;">
                                <p class="text-muted small">Immagine corrente (se carichi una nuova immagine, questa verrà sostituita)</p>
                            </div>
                        @endif
                        <input type="file" id="image" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Formati supportati: JPG, PNG, GIF (max 2MB)</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="body" class="form-label">Contenuto articolo</label>
                        <textarea id="body" name="body" class="form-control @error('body') is-invalid @enderror" rows="10">{{ old('body', $article->body) }}</textarea>
                        @error('body')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn" style="background-color: #ffeb3b; color: #000;">Salva modifiche</button>
                        <a href="{{ route('articoli.index') }}" class="btn btn-secondary">Annulla</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
