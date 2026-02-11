<x-layout title="{{ $title }}">
    <div class="container mt-5">
        <h1 class="text-center mb-5">{{ $title }}</h1>
        
        <div class="row {{ $articles->count() === 1 ? 'justify-content-center' : '' }}">
            @foreach($articles as $article)
                <div class="{{ $articles->count() === 1 ? 'col-md-6 col-lg-5' : 'col-md-6 col-lg-4' }} mb-4">
                    <div class="card h-100 shadow-sm">
                        @if($article->image)
                            <img src="{{ Storage::url($article->image) }}" class="card-img-top" alt="{{ $article->title }}" style="height: 200px; object-fit: cover;">
                        @endif
                        <div class="card-body d-flex flex-column">
                            @php($categoryName = $article->category->name ?? $article->category)
                            <a href="{{ route('articoli.index', ['category' => $categoryName]) }}" class="badge mb-2 text-decoration-none" style="background-color: #ffeb3b; color: black; width: fit-content;">{{ $categoryName }}</a>
                            <small class="text-muted mb-2">di {{ $article->user->name ?? 'Anonimo' }}</small>
                            <h5 class="card-title">{{ $article->title }}</h5>
                            <p class="card-text">{{ $article->description }}</p>
                            <div class="mt-auto">
                                <a href="{{ route('articoli.show', $article->id) }}" class="btn btn-sm" style="background-color: #ffeb3b; color: black;">Leggi di più</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layout>