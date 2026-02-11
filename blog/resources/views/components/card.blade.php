<div {{ $attributes->merge(['class' => 'col-lg-4 pb-4']) }}>
    <div class="p-4 mb-4 shadow rounded">
        <a href="{{ route('articles', ['category' => $category]) }}" class="text-info text-decoration-none"><small>{{ $category }}</small></a>
        <div class="text-muted small">di {{ $author ?? 'Anonimo' }}</div>
        <h4>{{ $title }}</h4>
        <div class="mt-5 text-end">
            <a href="{{ $url }}">Leggi di più</a>
        </div>
    </div>
</div>