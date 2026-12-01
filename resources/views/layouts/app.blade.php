<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem UKS') - UKS</title>
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
<header class="mobile-header">
    <a class="mobile-brand" href="{{ route('dashboard') }}">UKS</a>
    <button class="menu-toggle" type="button" aria-controls="appSidebar" aria-expanded="false" aria-label="Buka menu">☰</button>
</header>

<div class="app-shell">
    <aside class="app-sidebar" id="appSidebar" aria-labelledby="appSidebarLabel">
        <div class="sidebar-heading">
            <h2 class="sidebar-title" id="appSidebarLabel">UKS</h2>
            <button class="sidebar-close" type="button" aria-label="Tutup menu">×</button>
        </div>
        <a class="sidebar-brand" href="{{ route('dashboard') }}">UKS</a>
        <nav class="sidebar-nav" aria-label="Menu utama">
            <a class="sidebar-link @if(request()->routeIs('dashboard')) is-active @endif" href="{{ route('dashboard') }}">Dashboard</a>
            <a class="sidebar-link @if(request()->routeIs('siswa.*')) is-active @endif" href="{{ route('siswa.index') }}">Siswa</a>
            <a class="sidebar-link @if(request()->routeIs('obat.*')) is-active @endif" href="{{ route('obat.index') }}">Obat</a>
            <a class="sidebar-link @if(request()->routeIs('kunjungan.*')) is-active @endif" href="{{ route('kunjungan.index') }}">Kunjungan</a>
        </nav>
    </aside>
    <button class="sidebar-backdrop" type="button" aria-label="Tutup menu" hidden></button>

    <main class="main-content">
        <h1 class="page-title">@yield('title', 'Sistem Informasi UKS')</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
                <button class="alert-close" type="button" data-dismiss-alert aria-label="Tutup notifikasi">×</button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
                <button class="alert-close" type="button" data-dismiss-alert aria-label="Tutup notifikasi">×</button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                <strong>Periksa ULANG!!!!!</strong>
                <ul class="error-list">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script>
    const sidebar = document.querySelector('.app-sidebar');
    const menuToggle = document.querySelector('.menu-toggle');
    const sidebarBackdrop = document.querySelector('.sidebar-backdrop');

    function closeSidebar() {
        sidebar.classList.remove('is-open');
        sidebarBackdrop.hidden = true;
        menuToggle.setAttribute('aria-expanded', 'false');
    }

    menuToggle.addEventListener('click', () => {
        const isOpen = sidebar.classList.toggle('is-open');
        sidebarBackdrop.hidden = !isOpen;
        menuToggle.setAttribute('aria-expanded', String(isOpen));
    });

    document.querySelector('.sidebar-close').addEventListener('click', closeSidebar);
    sidebarBackdrop.addEventListener('click', closeSidebar);
    document.querySelectorAll('[data-dismiss-alert]').forEach((button) => {
        button.addEventListener('click', () => button.closest('.alert').remove());
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeSidebar();
        }
    });
</script>
</body>
</html>
