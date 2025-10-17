<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password User</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(180deg, #4fc3f7, #81d4fa);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            width: 400px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #0277bd;
            margin-bottom: 20px;
        }
        select, input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #b3e5fc;
            border-radius: 10px;
            font-size: 14px;
        }
        button {
            width: 100%;
            background: #00acc1;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 15px;
        }
        button:hover {
            background: #00838f;
        }
        .success {
            color: green;
            text-align: center;
            margin-bottom: 10px;
        }
        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
        .back {
            text-align: center;
            margin-top: 10px;
        }
        a {
            color: #0288d1;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Reset Password User</h2>

        {{-- Notifikasi sukses atau error --}}
        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        @if(session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif

        {{-- Form Reset Password --}}
        <form method="POST" action="{{ route('admin.reset_password.post') }}">
            @csrf

            <label for="user_id">Pilih User</label>
            <select name="user_id" id="user_id" required>
                <option value="">-- Pilih User --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                @endforeach
            </select>

            <input type="password" name="new_password" placeholder="Password Baru" required>
            <input type="password" name="new_password_confirmation" placeholder="Konfirmasi Password" required>

            <button type="submit">Reset Password</button>
        </form>

        <div class="back">
            <a href="/">⬅ Kembali ke Login</a>
        </div>
    </div>
</body>
</html>
