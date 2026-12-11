<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sahabat Jaya Bordir</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen px-4">
    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md border border-slate-200">
        <h1 class="text-2xl font-bold text-center text-blue-900">Login Admin</h1>
        <p class="text-center text-sm text-slate-500 mt-1">Sahabat Jaya Bordir Komputer & Konveksi</p>

        @if($errors->any())
            <div class="bg-red-50 text-red-700 text-sm p-3 rounded mt-4 border border-red-200">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="mt-6 space-y-4">
            {{ csrf_field() }}
            <div>
                <label class="block text-sm font-medium text-slate-700">Email Admin</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Password</label>
                <input type="password" name="password" required class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
            </div>
            <button type="submit" class="w-full bg-blue-900 hover:bg-blue-800 text-white font-bold py-2.5 rounded-lg transition">
                Masuk Dashboard
            </button>
        </form>
        <div class="mt-4 text-center">
            <a href="{{ route('home') }}" class="text-xs text-slate-500 hover:underline">&larr; Kembali ke Halaman Utama</a>
        </div>
    </div>
</body>
</html>