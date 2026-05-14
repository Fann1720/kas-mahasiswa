<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Kas Mahasiswa')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    </style>
</head>
<body class="bg-gray-900 text-white">
    <!-- Navbar -->
    <nav class="bg-gray-800 p-4 mb-6">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('dashboard') }}" class="text-xl font-bold text-green-400">Sistem Kas Mahasiswa</a>
            <div class="flex items-center gap-4">
                @if(auth()->guard('admin')->check())
                    <span class="bg-blue-900 px-4 py-2 rounded-full text-blue-300">
                        👤 {{ auth()->guard('admin')->user()->nama }} (Admin)
                    </span>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-900 px-4 py-2 rounded-full text-red-300 hover:bg-red-800">Logout</button>
                    </form>
                @else
                    <a href="{{ route('admin.login') }}" class="bg-blue-900 px-4 py-2 rounded-full text-blue-300 hover:bg-blue-800">🔑 Login Admin</a>
                @endif
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <div class="container mx-auto px-4">
        @yield('content')
    </div>
</body>
</html>