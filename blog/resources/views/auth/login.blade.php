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

            <button type="submit" class="btn w-80" style="background-color: #ffeb3b; color: #000;">Accedi</button>
        </form>
    </div>
</x-layout>