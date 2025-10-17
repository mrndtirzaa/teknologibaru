<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Keuangan</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(180deg, #4fc3f7, #81d4fa);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 350px;
            text-align: center;
        }
        h2 {
            color: #0277bd;
            margin-bottom: 25px;
        }
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #b3e5fc;
            border-radius: 10px;
            margin-bottom: 15px;
            outline: none;
            font-size: 15px;
        }
        input:focus {
            border-color: #0288d1;
        }
        button {
            background-color: #00acc1;
            border: none;
            color: white;
            padding: 12px;
            border-radius: 10px;
            width: 100%;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background-color: #00838f;
        }
        .link {
            margin-top: 15px;
            font-size: 14px;
        }
        a {
            color: #0288d1;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        /* Tombol admin */
        .admin-btn {
            margin-top: 15px;
            background-color: #f57c00;
        }
        .admin-btn:hover {
            background-color: #ef6c00;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Login Akun</h2>

        @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif

        @if($errors->any())
            <p style="color: red;">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Masuk</button>
        </form>

        <!-- 🔹 Tombol Admin -->
        <button class="admin-btn" onclick="masukSebagaiAdmin()">Masuk sebagai Admin</button>

        <div class="link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
        </div>
    </div>

    <script>
    function masukSebagaiAdmin() {
        const kode = prompt("Masukkan kode akses admin:");
        if (kode === "admin123") {
            window.location.href = "{{ route('admin.reset_password') }}";
        } else if (kode !== null) {
            alert("❌ Kode admin salah!");
        }
    }
</script>

</body>
</html>
