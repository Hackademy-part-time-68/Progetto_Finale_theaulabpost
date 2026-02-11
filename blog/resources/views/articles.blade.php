<x-layout title="{{ $title }}">
    <div class="container mt-5">
        @if($title)
            <h1 class="title">{{ $title }}</h1>
        @else
            <h1>Nessun titolo</h1>
        @endif

        <div class="mt-5">
            <div class="row">
                @foreach($articles as $id => $article)
                    @if($article['visible'])
                        <x-card 
                            category="{{ $article['category'] }}"
                            title="{{ $article['title'] }}"
                            url="{{ route('guidaphp', ['id' => $id]) }}"
                        />
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</x-layout>

