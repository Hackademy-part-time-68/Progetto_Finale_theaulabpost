<x-layout title="{{ $title }}">
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h1>{{ $title }}</h1>
                
                <form action="{{ route('articoli.store') }}" method="POST" enctype="multipart/form-data" class="mt-4">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Titolo</label>
                        <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" maxlength="150">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="category" class="form-label">Categoria</label>
                        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror">
                            <option value="" {{ old('category') == '' ? 'selected' : '' }}>Seleziona una categoria</option>
                            <option value="Articolo" {{ old('category') == 'Articolo' ? 'selected' : '' }}>Articolo</option>
                            <option value="Elettronica" {{ old('category') == 'Elettronica' ? 'selected' : '' }}>Elettronica</option>
                            <option value="Auto" {{ old('category') == 'Auto' ? 'selected' : '' }}>Auto</option>
                            <option value="Musica" {{ old('category') == 'Musica' ? 'selected' : '' }}>Musica</option>
                            <option value="Abbigliamento" {{ old('category') == 'Abbigliamento' ? 'selected' : '' }}>Abbigliamento</option>
                            <option value="Collezionismo" {{ old('category') == 'Collezionismo' ? 'selected' : '' }}>Collezionismo</option>
                            <option value="News" {{ old('category') == 'News' ? 'selected' : '' }}>News</option>
                            <option value="Servizi" {{ old('category') == 'Servizi' ? 'selected' : '' }}>Servizi</option>
                            <option value="Console e videogiochi" {{ old('category') == 'Console e videogiochi' ? 'selected' : '' }}>Console e videogiochi</option>
                            <option value="Telefonia" {{ old('category') == 'Telefonia' ? 'selected' : '' }}>Telefonia</option>
                            <option value="Altro" {{ old('category') == 'Altro' ? 'selected' : '' }}>Altro</option>
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Descrizione breve</label>
                        <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="3" maxlength="255">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Immagine</label>
                        <input type="file" id="image" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Formati supportati: JPG, PNG, GIF (max 2MB)</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="body" class="form-label">Contenuto articolo</label>
                        <textarea id="body" name="body" class="form-control @error('body') is-invalid @enderror" rows="10">{{ old('body') }}</textarea>
                        @error('body')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn" style="background-color: #ffeb3b; color: #000;">Pubblica articolo</button>
                        <a href="{{ route('articoli.index') }}" class="btn btn-secondary">Annulla</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
