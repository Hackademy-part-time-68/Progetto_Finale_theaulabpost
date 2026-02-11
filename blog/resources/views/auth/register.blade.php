<x-layout title="registrati">
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-4 mx-auto">
                <h1>Registrati</h1>
                
                <form action="/register" method="POST" class="mt-5">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Nome</label>
                        <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}">
                        @error('name')
                            <span class="small text-danger fw-bold">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}">
                        @error('email')
                            <span class="small text-danger fw-bold">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control">
                        @error('password')
                            <span class="small text-danger fw-bold">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Conferma Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                    </div>
                    
                    <button type="submit" class="btn w-80" style="background-color: #ffeb3b; color: #000;">Registrati</button>
                </form>
                
                <p class="text-center mt-3">
                    Hai già un account? <a href="/login">Accedi</a>
                </p>
            </div>
        </div>
    </div>
</x-layout>