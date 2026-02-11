<x-layout title="login">
    <div class="container mt-5">
      <div class="row">
        <div class="col-lg-4 mx-auto">
            <h1 class="mb-4">Login</h1>

            <form method="POST" action="{{ route('login') }}" class="w-50">
                @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-3">
                <button type="submit" class="btn text-dark" style="background-color: #ffeb3b; min-width: 180px;">Accedi</button>
                <a href="{{ route('password.request') }}" class="btn text-dark" style="background-color: #ffeb3b; min-width: 180px;">Recupera credenziali</a>
            </div>
        </form>
    </div>
</x-layout>