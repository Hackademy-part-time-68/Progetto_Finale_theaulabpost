<x-layout title="{{ $title }}">
    <div class="container mt-5">
        @if($title)
            <h1 class="title chi-siamo-title">{{ $title }}</h1>
        @else
            <h1>Nessun titolo</h1>
        @endif

        <div class="mt-5">
            <div class="row">
                @foreach($peoples as $id => $people)
                    @if($people['visible'])
                    <div class="col-lg-4 pb-4 d-flex">
                        <div class="p-4 mb-4 shadow rounded w-100 h-100 d-flex flex-column" style="background-color: #ffeb3b; color: #000;">
                            <h4>{{ $people['name'] }}</h4>
                            <small class="text-dark">{{ $people['role'] }}</small>
                            <div class="mt-auto text-end">
                                <a href="{{ route('alessandro', ['id' => $id]) }}" class="text-dark fw-bold">Leggi di più</a>
                            </div>
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</x-layout>