<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #1a1a1a; color: white; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background-color: #2a2a2a; border-radius: 12px; padding: 32px; width: 100%; max-width: 400px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #d1d5db; }
        input { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #3a3a3a; background-color: #1a1a1a; color: white; box-sizing: border-box; }
        input:focus { outline: none; border-color: #4ade80; }
        .btn { width: 100%; padding: 12px; border-radius: 8px; border: none; cursor: pointer; font-size: 16px; font-weight: 600; }
        .btn-primary { background-color: #4ade80; color: #1a1a1a; }
        .btn-primary:hover { background-color: #22c55e; }
        .error { color: #f87171; margin-top: 8px; font-size: 14px; }
        .back-link { color: #9ca3af; text-decoration: none; display: block; margin-top: 16px; text-align: center; }
        .back-link:hover { color: #d1d5db; }
    </style>
</head>
<body>
    <div class="login-card">
        <h1 class="text-2xl font-bold mb-2 text-center">Login Admin</h1>
        <p class="text-gray-400 text-center mb-6">Sistem Kas Mahasiswa</p>

        @if(session('error'))
            <div class="error text-center mb-4">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Masuk</button>
        </form>
        <a href="{{ route('dashboard') }}" class="back-link">← Kembali ke Dashboard</a>
    </div>
</body>
</html>