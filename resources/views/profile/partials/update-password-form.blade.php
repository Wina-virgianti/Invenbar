<section>
    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="row mb-3">
            <div class="col-md-12">
                <x-form-input label="Password Saat Ini" name="current_password" type="password" required />
                <x-input-error :messages="$errors->updatePassword->get('current_password')" />
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <x-form-input label="Password Baru" name="password" type="password" required />
                <x-input-error :messages="$errors->updatePassword->get('password')" />
            </div>
            <div class="col-md-6">
                <x-form-input label="Konfirmasi Password Baru" name="password_confirmation" type="password" required />
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
            </div>
        </div>

        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            Pastikan password minimal 8 karakter dan mengandung kombinasi huruf dan angka.
        </div>

        <div class="mt-4">
            <x-primary-button>
                {{ __('Update Password') }}
            </x-primary-button>

            @if (session('status') === 'password-updated')
                <span class="text-success ms-2">
                    {{ __('Password berhasil diperbarui.') }}
                </span>
            @endif
        </div>
    </form>
</section>
