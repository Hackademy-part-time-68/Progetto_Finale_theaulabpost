<x-layout title="{{ $title }}">
    <div class="container mt-5">
        <a href="{{ route('articles') }}" class="btn btn-secondary mb-4">← Torna agli articoli</a>
        
        <div class="mt-4">
            <small class="text-info">{{ $category }}</small>
            <h1>{{ $title }}</h1>
        </div>

        <div class="mt-5">
            {!! $content !!}
        </div>
    </div>
</x-layout>