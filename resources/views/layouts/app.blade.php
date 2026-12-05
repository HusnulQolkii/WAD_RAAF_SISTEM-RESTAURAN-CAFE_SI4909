<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
    <title>{{ $cfg['judul'] }} - CafeKu</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">C</div>
            <div>
                <strong>CafeKu</strong>
                <small>Manajemen Restoran</small>
            </div>
        </div>

        <div class="nav-label">MENU UTAMA</div>

        @foreach (config('cafeku.modul') as $key => $item)
            <a class="nav {{ $modul === $key ? 'selected' : '' }}"
               href="{{ route('cafe.index', $key) }}">
                {{ $item['ikon'] }}
                &nbsp;
                {{ $item['judul'] }}
            </a>
        @endforeach

        <div class="side-footer">
             Restoran & Cafe
            <br>
        </div>
    </aside>

    <main class="main">
        <div class="topbar">
            <span>ADMINISTRASI / {{ $cfg['judul'] }}</span>
            <span class="user-box">
                <span class="env">● {{ auth()->user()->name }}</span>
                <form method="post" action="{{ route('logout') }}" class="logout-form">
                    @csrf
                    <button type="submit" class="logout">Keluar</button>
                </form>
            </span>
        </div>

        <section class="content">
            @yield('content')
        </section>

        <footer class="footer">CafeKu Restoran & Cafe</footer>
    </main>
</div>

</body>
</html>
=======

    <title>@yield('title') - Restoran Cafe</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Background halaman: #f5f7f8 */
        body.bg-light {
            background-color: #f5f7f8 !important;
        }

        /* Navbar: sidebar admin #183d3b */
        .navbar.bg-danger {
            background-color: #183d3b !important;
        }

        /* Logo C: #f3b56e */
        .navbar-brand .logo-c {
            color: #f3b56e;
            font-weight: 700;
        }

        /* Alert sukses: #eaf6ee */
        .alert.alert-success {
            background-color: #eaf6ee;
            border-color: #c9e8d4;
            color: #1e5c3a;
        }

        /* Alert error: tombol hapus #be5353 */
        .alert.alert-danger {
            background-color: #fbe9e9;
            border-color: #f0c2c2;
            color: #8a2d2d;
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-danger">
        <div class="container">
            <a class="navbar-brand" href="{{ route('categories.index') }}">
                Restoran <span class="logo-c">C</span>afe
            </a>
        </div>
    </nav>

    <main class="container py-4">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </main>

</body>
</html>
>>>>>>> 56b1cb55f67458be1b1f0af1b27b76e818760d54
