<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'High&Dry Laundry')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f6f8fb; }
        .brand { font-weight:700; letter-spacing:.3px; }
        .card-service img { height:160px; object-fit:cover; }
        .hero { background:linear-gradient(135deg,#0d6efd,#20c997); color:#fff; border-radius:1rem; }
    </style>
</head>
<body>
    @include('partials.navbar')
    @include('partials.flash')
    <main class="container py-4">@yield('content')</main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
