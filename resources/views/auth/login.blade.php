<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin - CafeKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: #f5f7f8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 430px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 35px rgba(24, 61, 59, 0.08);
        }

        .logo {
            width: 55px;
            height: 55px;
            background: #183d3b;
            color: #f3b56e;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Manrope', sans-serif;
            font-size: 30px;
            font-weight: 800;
            margin: 0 auto 18px;
        }

        .login-title {
            color: #183d3b;
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
        }

        .form-label {
            color: #183d3b;
            font-weight: 600;
        }

        .form-control {
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #dce5e3;
        }

        .form-control:focus {
            border-color: #227b72;
            box-shadow: 0 0 0 3px rgba(34, 123, 114, 0.12);
        }

        .btn-login {
            background: #227b72;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-weight: 700;
            border: none;
            width: 100%;
        }

        .btn-login:hover {
            background: #183d3b;
            color: white;
        }

        .back-link {
            color: #227b72;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="text-center mb-4">
            <div class="logo">C</div>

            <h3 class="login-title">CafeKu</h3>

            <p class="text-secondary">
                Silakan login untuk mengelola restoran
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email Admin</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-login">
                Login
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('pelanggan.index') }}" class="back-link">
                &larr; Kembali ke Beranda
            </a>
        </div>

    </div>

</body>
</html>
