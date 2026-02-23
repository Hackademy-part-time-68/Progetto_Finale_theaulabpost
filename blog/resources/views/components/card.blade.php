<div {{ $attributes->merge(['class' => 'col-lg-4 pb-4 d-flex']) }}>
    <div class="p-4 mb-4 shadow rounded d-flex flex-column w-100 h-100 article-card">
        <a href="{{ route('articles', ['category' => $category]) }}" class="text-info text-decoration-none"><small>{{ $category }}</small></a>
        <div class="text-muted small">di {{ $author ?? 'Anonimo' }}</div>
        <h4 class="article-card-title">{{ $title }}</h4>
        <div class="mt-auto d-flex justify-content-between align-items-center">
            <a href="{{ $url }}">Leggi di più</a>
            <small class="text-secondary">{{ $readingTime ?? 1 }} min di lettura</small>
        </div>
    </div>
</div>