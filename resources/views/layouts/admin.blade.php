<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - High&Dry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f6f8fb; }
        .sidebar { min-height:100vh; background:#fff; border-right:1px solid #e5e8ec; }
        .sidebar .nav-link { color:#444; border-radius:.5rem; }
        .sidebar .nav-link.active { background:#0d6efd; color:#fff; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-2 sidebar p-3">
            <h5 class="text-primary fw-bold mb-4">High&amp;Dry Admin</h5>
            <ul class="nav nav-pills flex-column gap-1">
                @php
                    $menus = [
                        ['admin.dashboard', 'Dashboard', 'admin.dashboard'],
                        ['admin.services.index', 'Kelola Layanan', 'admin.services.*'],
                        ['admin.promos.index', 'Kelola Promo', 'admin.promos.*'],
                        ['admin.orders.index', 'Kelola Pesanan', 'admin.orders.*'],
                        ['admin.customers.index', 'Kelola Pelanggan', 'admin.customers.*'],
                        ['admin.reports.index', 'Laporan Transaksi', 'admin.reports.*'],
                    ];
                @endphp
                @foreach ($menus as [$route, $label, $pattern])
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}">{{ $label }}</a>
                    </li>
                @endforeach
            </ul>
            <hr>
            <a href="{{ route('home') }}" class="small d-block mb-2">&larr; Lihat situs publik</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-secondary btn-sm w-100">Keluar</button>
            </form>
        </aside>
        <main class="col-md-10 p-4">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>