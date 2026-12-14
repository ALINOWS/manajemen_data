<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Data Siswa') | SiswaKita</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ route('students.index') }}">
                <span class="brand-mark">S</span>
                <span class="brand-copy">
                    <strong>SiswaKita</strong>
                    <small>Manajemen data siswa</small>
                </span>
            </a>
            <nav class="main-nav" aria-label="Navigasi utama">
                <a class="{{ request()->routeIs('students.index') ? 'active' : '' }}" href="{{ route('students.index') }}">Data siswa</a>
                <a class="nav-add" href="{{ route('students.create') }}"><span aria-hidden="true">+</span> Tambah siswa</a>
            </nav>
        </div>
    </header>

    <main class="page-shell">
        @if (session('success'))
            <div class="alert alert-success" role="status">
                <span class="alert-icon" aria-hidden="true">&#10003;</span>
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <span>SiswaKita</span>
        <span>Aplikasi latihan Laravel &middot; Data tersimpan di database</span>
    </footer>
</body>
</html>
