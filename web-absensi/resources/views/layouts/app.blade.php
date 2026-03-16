<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Web Absensi')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/">Web Absensi</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/">Home</a>
                @auth
                    <a class="nav-link" href="/absensi">Absensi</a>
                    @if(auth()->user()->role === 'admin')
                        <a class="nav-link" href="/admin/dashboard">Dashboard Admin</a>
                    @endif
                    <a class="nav-link" href="/rekap">Rekap Saya</a>
                    <form method="POST" action="/logout" class="d-inline">
                        @csrf
                        <button class="nav-link btn btn-link">Logout</button>
                    </form>
                @else
                    <a class="nav-link" href="/login">Login</a>
                    <a class="nav-link" href="/register">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container mt-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
