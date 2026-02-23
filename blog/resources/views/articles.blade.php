<x-layout title="{{ $title }}">
    <div class="container mt-5">
        @if($title)
            <h1 class="title">{{ $title }}</h1>
        @else
            <h1>Nessun titolo</h1>
        @endif

        <div class="mt-5">
            <div class="row {{ $articles->count() === 1 ? 'justify-content-center' : '' }}">
                @forelse($articles as $article)
                    @php($categoryName = $article->category->name ?? $article->category)
                    <x-card 
                        class="{{ $articles->count() === 1 ? 'col-md-6 col-lg-5' : 'col-md-6 col-lg-4' }}"
                        category="{{ $categoryName }}"
                        title="{{ $article->title }}"
                        author="{{ $article->user->name ?? 'Anonimo' }}"
                        reading-time="{{ $article->reading_time }}"
                        url="{{ route('articles.show', $article->id) }}"
                    />
                @empty
                    <div class="col-12">
                        <p class="text-muted">Nessun articolo disponibile al momento.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layout>

