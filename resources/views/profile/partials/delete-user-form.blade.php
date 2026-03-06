<section>
    <div class="alert alert-danger">
        <h6 class="alert-heading fw-bold">
            <i class="fas fa-exclamation-triangle me-2"></i>
            {{ __('Area Berbahaya') }}
        </h6>
        <p class="mb-0">
            {{ __('Setelah akun Anda dihapus, semua data dan sumber daya akan dihapus secara permanen. Sebelum menghapus akun, pastikan untuk mengunduh data atau informasi yang ingin Anda simpan.') }}
        </p>
    </div>

    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirm-user-deletion">
        <i class="fas fa-trash-alt me-2"></i>
        {{ __('Hapus Akun') }}
    </button>

    <div class="modal fade" id="confirm-user-deletion" tabindex="-1" aria-labelledby="confirm-user-deletion-label" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirm-user-deletion-label">
                        {{ __('Konfirmasi Hapus Akun') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div class="modal-body">
                        <p class="text-danger">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ __('Apakah Anda yakin ingin menghapus akun?') }}
                        </p>
                        <p class="text-muted small">
                            {{ __('Setelah akun Anda dihapus, semua data akan hilang secara permanen. Masukkan password Anda untuk mengkonfirmasi.') }}
                        </p>

                        <x-form-input label="Password" name="password" type="password" required />
                        <x-input-error :messages="$errors->userDeletion->get('password')" />
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>
                            {{ __('Batal') }}
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash-alt me-2"></i>
                            {{ __('Hapus Akun') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
