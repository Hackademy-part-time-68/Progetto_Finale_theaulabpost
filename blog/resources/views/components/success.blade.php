@if(session()->has('success'))
    <div class="alert alert-success mt-4">
        {{ session('success') }}
    </div>
@endif

@if(session()->has('error'))
    <div class="alert alert-danger mt-4">
        {{ session('error') }}
    </div>
@endif