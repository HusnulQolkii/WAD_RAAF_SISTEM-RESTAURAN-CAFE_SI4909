<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - CafeKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7f8;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #183d3b;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            padding: 25px 15px;
            z-index: 1000;
        }

        .sidebar-brand {
            color: white;
            font-size: 23px;
            font-weight: 700;
            text-decoration: none;
            padding: 0 15px 35px;
        }

        .sidebar-brand .logo-c {
            color: #f3b56e;
        }

        .sidebar-label {
            color: #a9c0bd;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 0 15px;
            margin-bottom: 12px;
        }

        .sidebar .nav-link {
            color: #ffffff;
            padding: 12px 15px;
            margin-bottom: 7px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: 0.2s;
        }

        .sidebar .nav-link:hover {
            background-color: #2c5b56;
            color: white;
        }

        .sidebar .nav-link.active {
            background-color: #2c5b56;
            color: white;
            font-weight: 600;
        }

        .sidebar .nav-link i {
            font-size: 18px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 15px 5px 0;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
        }

        .alert.alert-success {
            background-color: #eaf6ee;
            border-color: #c9e8d4;
            color: #1e5c3a;
        }

        .alert.alert-danger {
            background-color: #fbe9e9;
            border-color: #f0c2c2;
            color: #8a2d2d;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
                padding: 20px 12px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <a href="{{ route('menus.index') }}" class="sidebar-brand">
            Restoran <span class="logo-c">C</span>afe
        </a>

        <div class="sidebar-label">
            MENU UTAMA
        </div>

        <nav class="nav flex-column">

            <a href="{{ route('categories.index') }}"
               class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i>
                Kategori
            </a>

            <a href="{{ route('menus.index') }}"
               class="nav-link {{ request()->routeIs('menus.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i>
                Data Menu
            </a>

        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-danger w-100">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <main class="main-content">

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
