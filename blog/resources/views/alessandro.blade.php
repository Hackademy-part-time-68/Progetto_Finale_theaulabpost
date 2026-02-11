<x-layout title="{{ $title }}">
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <a href="{{ route('chi_siamo') }}" class="btn mb-4" style="background-color: #ffeb3b; color: #000;">← Torna a Chi Siamo</a>
                
                <div class="mt-4">
                    <small class="text-dark fw-bold">{{ $role }}</small>
                    <h1>{{ $title }}</h1>
                </div>

                <hr class="my-4">

                <div class="mt-4">
                    {!! $content !!}
                </div>
            </div>
        </div>
    </div>
</x-layout>