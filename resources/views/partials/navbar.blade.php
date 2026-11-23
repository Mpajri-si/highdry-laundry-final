<nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm">
    <div class="container">
        <a class="navbar-brand brand text-primary" href="{{ route('home') }}">High&amp;Dry Laundry</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('services.*') ? 'active fw-semibold' : '' }}" href="{{ route('services.index') }}">Layanan</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('promos.*') ? 'active fw-semibold' : '' }}" href="{{ route('promos.index') }}">Promo</a></li>
                @auth
                    @if (auth()->user()->role === 'pelanggan')
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('orders.*') ? 'active fw-semibold' : '' }}" href="{{ route('orders.index') }}">Pesanan Saya</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('profile.*') ? 'active fw-semibold' : '' }}" href="{{ route('profile.edit') }}">Profil</a></li>
                    @endif
                @endauth
            </ul>
            <div class="d-flex align-items-center gap-2">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm">Dashboard Admin</a>
                    @endif
                    <span class="text-muted small">Halo, {{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-outline-secondary btn-sm">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
