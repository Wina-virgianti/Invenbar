<x-guest-layout>
    <div class="login-form">
        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <h5 class="text-center mb-4">Login InvenBar</h5>

        <form method="POST" action="{{ route('login') }}" id="login-form" autocomplete="off">
            @csrf

            <!-- Email Address -->
            <div class="form-group mb-3">
                <label class="form-label" for="email">Email</label>
                <input 
                    id="email" 
                    type="email" 
                    class="form-control @error('email') is-invalid @enderror"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="Masukkan email anda"
                >
                <x-input-error :messages="$errors->get('email')" />
            </div>

            <!-- Password -->
            <div class="form-group mb-3">
                <label class="form-label" for="password">Password</label>
                <input 
                    id="password" 
                    type="password" 
                    class="form-control @error('password') is-invalid @enderror"
                    name="password"
                    required
                    placeholder="Masukkan password anda"
                >
                <x-input-error :messages="$errors->get('password')" />
            </div>

            <!-- Remember Me -->
            <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember">Ingat Saya</label>
            </div>

            <!-- Submit Button -->
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary" id="login-button">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                </button>
            </div>

            @if (Route::has('password.request'))
            <div class="text-center mt-3">
                <a href="{{ route('password.request') }}" class="text-decoration-none">
                    Lupa Password?
                </a>
            </div>
            @endif
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loginForm = document.getElementById('login-form');
            const loginButton = document.getElementById('login-button');

            // Pastikan tombol kembali aktif jika reload karena error
            if (loginButton) {
                loginButton.disabled = false;
                loginButton.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Login';
            }

            loginForm.addEventListener('submit', function() {
                if (loginButton) {
                    loginButton.disabled = true;
                    loginButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';
                }
            });
        });
    </script>
</x-guest-layout>
