<nav class="navbar navbar-expand-lg navbar-dark bg-primary border-bottom sticky-top">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}">
            <x-application-logo class="text-white" style="height: 24px; width:auto;" />
            <span class="ms-2 fw-semibold">InvenBar</span>
        </a>

        <!-- Toggler (hamburger) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Left Side -->
           <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <x-nav-link :active="request()->routeIs('dashboard')" :href="route('dashboard')">
                        Dashboard
                    </x-nav-link>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('barang.*') || request()->routeIs('peminjaman.*') ? 'active' : '' }}" href="#" id="inventarisDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Inventaris
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="inventarisDropdown">
                        <li><a class="dropdown-item" href="{{ route('barang.index') }}">Barang</a></li>
                        <li><a class="dropdown-item" href="{{ route('peminjaman.index') }}">Peminjaman</a></li>
                        <li><a class="dropdown-item" href="{{ route('pemeliharaan.index') }}">Pemeliharaan</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <x-nav-link :active="request()->routeIs('lokasi.index')" :href="route('lokasi.index')">
                        Lokasi
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link :active="request()->routeIs('kategori.index')" :href="route('kategori.index')">
                        Kategori
                    </x-nav-link>
                </li>
                <li class="nav-item">
                    <x-nav-link :active="request()->routeIs('laporan.peminjaman.index')" :href="route('laporan.peminjaman.index')">
                        Laporan Peminjaman
                    </x-nav-link>
                </li>
                @role('admin')
                <li class="nav-item">
                    <x-nav-link :active="request()->routeIs('user.index')" :href="route('user.index')">
                        User
                    </x-nav-link>
                </li>
                @endrole
            </ul>

            <!-- Right Side -->
            <ul class="navbar-nav ms-auto">
                <!-- Dropdown User -->
                <x-dropdown>
                    <x-slot name="trigger">
                        {{ Auth::user()->name }}
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </ul>
        </div>
    </div>
</nav>
