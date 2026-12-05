<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Beranda') - CafeKu</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #183d3b;
            --secondary: #227b72;
            --accent: #f3b56e;
            --background: #f5f7f8;
            --text: #203335;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--background);
            color: var(--text);
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
        }

        .navbar-cafeku {
            background-color: white;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        }

        .brand-c {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background-color: var(--accent);
            color: var(--primary);
            font-weight: 800;
            margin-right: 8px;
        }

        .brand-name {
            color: var(--primary);
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 22px;
        }

        .navbar-cafeku .nav-link {
            color: var(--text);
            font-weight: 600;
            margin-left: 15px;
        }

        .navbar-cafeku .nav-link:hover {
            color: var(--secondary);
        }

        .btn-cafeku {
            background-color: var(--secondary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 22px;
            font-weight: 700;
        }

        .btn-cafeku:hover {
            background-color: var(--primary);
            color: white;
        }

        .footer-cafeku {
            background-color: var(--primary);
            color: white;
            padding: 30px 0;
            margin-top: 60px;
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-cafeku sticky-top">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center" href="{{ route('pelanggan.index') }}">
                <span class="brand-c">C</span>
                <span class="brand-name">CafeKu</span>
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarCafeKu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCafeKu">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pelanggan.index') }}">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pelanggan.index') }}#menu">
                            Menu
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pelanggan.index') }}#tentang">
                            Tentang
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <!-- KONTEN HALAMAN -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer-cafeku" id="tentang">
        <div class="container text-center">
            <h4>CafeKu</h4>
            <p class="mb-0">
                Sajian lezat untuk menemani setiap momen Anda.
            </p>
            <small class="d-block mt-3">
                © {{ date('Y') }} CafeKu. All Rights Reserved.
            </small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
