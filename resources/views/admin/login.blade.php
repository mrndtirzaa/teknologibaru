<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(180deg, #4fc3f7, #81d4fa);
            display: flex; justify-content: center; align-items: center; height: 100vh;
        }
        form {
            background: white; padding: 30px; border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 300px; text-align: center;
        }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 6px; }
        button { background: #0288d1; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; }
        .error { color: red; font-size: 14px; }
    </style>
</head>
<body>
    <form method="POST" action="{{ route('admin.login.post') }}">
        @csrf
        <h2>Login Admin</h2>
        <input type="password" name="password" placeholder="Masukkan Password Admin">
        @error('password') <p class="error">{{ $message }}</p> @enderror
        <button type="submit">Login</button>
    </form>
</body>
</html>
