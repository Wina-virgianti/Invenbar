<x-main-layout :title-page="__('Profile')">
    <div class="row">
        <!-- Informasi Profil -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <img src="{{ asset('images/ic-user.png') }}" alt="avatar"
                         class="rounded-circle img-fluid" style="width: 150px;">
                    <h5 class="my-3">{{ Auth::user()->name }}</h5>
                    <p class="text-muted mb-1">{{ Auth::user()->getRoleNames()->first() }}</p>
                    <p class="text-muted mb-4">{{ Auth::user()->email }}</p>
                </div>
            </div>
        </div>

        <!-- Form Update -->
        <div class="col-md-8">
            <!-- Update Profile Information -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-4">{{ __('Informasi Profil') }}</h5>
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-4">{{ __('Update Password') }}</h5>
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete Account -->
            @if (Route::has('profile.destroy'))
            <div class="card bg-light">
                <div class="card-body">
                    <h5 class="card-title mb-4">{{ __('Hapus Akun') }}</h5>
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
            @endif
        </div>
    </div>
</x-main-layout>
