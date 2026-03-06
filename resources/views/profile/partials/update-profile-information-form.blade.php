<section>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="row mb-3">
            <div class="col-md-6">
                <x-form-input label="Nama Lengkap" name="name" :value="$user->name" required autofocus />
            </div>
            <div class="col-md-6">
                <x-form-input label="Email" name="email" type="email" :value="$user->email" required />
            </div>
        </div>

        @if($user->roles->isNotEmpty())
        <div class="mb-3">
            <label class="form-label">Role</label>
            <div>
                @foreach($user->roles as $role)
                    <span class="badge bg-primary">{{ $role->name }}</span>
                @endforeach
            </div>
        </div>
        @endif

        @if($user->permissions->isNotEmpty())
        <div class="mb-3">
            <label class="form-label">Permissions</label>
            <div>
                @foreach($user->permissions as $permission)
                    <span class="badge bg-info">{{ $permission->name }}</span>
                @endforeach
            </div>
        </div>
        @endif

                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                <div class="alert alert-warning">
                    <p class="mb-0">
                        {{ __('Email anda belum diverifikasi.') }}

                        <button form="send-verification" class="btn btn-link text-primary p-0 ms-2 text-decoration-none">
                            {{ __('Klik disini untuk mengirim ulang email verifikasi.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="text-success mt-2 mb-0">
                            {{ __('Link verifikasi baru telah dikirim ke email anda.') }}
                        </p>
                    @endif
                </div>
            @endif

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>
                {{ __('Simpan Perubahan') }}
            </button>

            @if (session('status') === 'profile-updated')
                <span class="text-success ms-2">
                    <i class="fas fa-check me-1"></i>
                    {{ __('Berhasil disimpan.') }}
                </span>
            @endif
        </div>
    </form>
</section>
