<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Keuangan</title>
    <style>
        /* ===== Tema Laut Minimalis ===== */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom, #87ceeb, #1e90ff); /* Gradasi biru laut */
            min-height: 100vh;
            color: #fff;
        }

        /* ===== Navigasi ===== */
        nav {
            background: rgba(0, 0, 50, 0.3);
            padding: 15px;
            text-align: center;
        }

        nav a {
            color: #e0f7fa;
            text-decoration: none;
            font-weight: bold;
            margin: 0 15px;
            transition: color 0.3s ease;
        }

        nav a:hover {
            color: #ffd700; /* Efek hover keemasan */
        }

        /* ===== Container Utama ===== */
        .container {
            max-width: 800px;
            background: rgba(255, 255, 255, 0.15); /* Semi transparan */
            margin: 40px auto;
            padding: 30px;
            border-radius: 15px;
            backdrop-filter: blur(5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        h2, h4 {
            text-align: center;
            color: #fff;
        }

        /* ===== Daftar Data ===== */
        ul {
            list-style: none;
            padding: 0;
        }

        li {
            background: rgba(255, 255, 255, 0.2);
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        /* ===== Tombol ===== */
        .btn {
            display: inline-block;
            text-decoration: none;
            background: #00bcd4;
            color: #fff;
            padding: 10px 15px;
            border-radius: 6px;
            text-align: center;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background: #0097a7;
        }

        /* ===== Form ===== */
        .form-box {
            background: rgba(255, 255, 255, 0.2);
            padding: 30px;
            border-radius: 15px;
            max-width: 400px;
            margin: 40px auto;
            backdrop-filter: blur(5px);
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 15px;
        }

        .form-group label {
            margin-bottom: 5px;
            font-weight: bold;
            color: #fff;
        }

        .form-group input,
        .form-group select {
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
            outline: none;
        }

        .btn-submit {
            display: block;
            width: 100%;
            padding: 10px;
            background: #00bcd4;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-submit:hover {
            background: #0097a7;
        }
    </style>
</head>
<body>

    <!-- ===== Navigasi ===== -->
    <nav>
        <a href="{{ url('/keuangan') }}">Dashboard</a>
        <a href="{{ url('/transaksi/create') }}">Tambah Transaksi</a>
    </nav>

    <!-- ===== Konten Dinamis dari Blade ===== -->
    <div class="container">
        @yield('content')
    </div>

</body>
</html>
