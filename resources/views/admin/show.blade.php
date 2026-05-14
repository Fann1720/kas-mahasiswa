<!DOCTYPE html>
<html>
<head>
    <title>Detail Admin</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .card { border: 1px solid #ddd; padding: 20px; border-radius: 5px; max-width: 400px; }
        .btn { padding: 8px 15px; text-decoration: none; border-radius: 3px; color: white; margin-top: 10px; display: inline-block; }
        .btn-secondary { background-color: #6c757d; }
    </style>
</head>
<body>
    <h1>Detail Admin</h1>
    <div class="card">
        <p><strong>ID:</strong> {{ $admin->id }}</p>
        <p><strong>Username:</strong> {{ $admin->username }}</p>
        <p><strong>Nama:</strong> {{ $admin->nama }}</p>
        <p><strong>Dibuat Pada:</strong> {{ $admin->created_at }}</p>
    </div>
    <a href="{{ route('admin.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
</body>
</html>