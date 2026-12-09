<x-layouts.auth title="Login Admin">
    <div class="text-center mb-4">
        <i class="bi bi-mortarboard-fill text-primary fs-1"></i>
        <h1 class="h4 mt-2">Login Admin</h1>
        <p class="text-muted small mb-0">{{ config('app.name') }}</p>
    </div>

    <x-alert />

    <form action="{{ route('login.store') }}" method="POST" novalidate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror" autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password"
                   class="form-control @error('password') is-invalid @enderror">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>

        <button class="btn btn-primary w-100">Masuk</button>
    </form>

    <div class="text-center mt-3">
        <a href="{{ route('home') }}" class="small text-decoration-none">&larr; Kembali ke beranda</a>
    </div>
</x-layouts.auth>