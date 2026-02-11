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
                        <label for="category_id" class="form-label">Categoria</label>
                        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">Seleziona una categoria</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tag</label>
                        <div class="d-flex flex-wrap gap-2">
                            @php($selectedTags = old('tags', $article->tags->pluck('id')->toArray()))
                            @forelse($tags as $tag)
                                <label class="btn btn-outline-secondary btn-sm">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" class="form-check-input me-1" {{ in_array($tag->id, $selectedTags) ? 'checked' : '' }}>
                                    {{ $tag->name }}
                                </label>
                            @empty
                                <span class="text-muted">Nessun tag disponibile</span>
                            @endforelse
                        </div>
                        @error('tags')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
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
