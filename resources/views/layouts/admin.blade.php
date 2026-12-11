<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Sahabat Jaya Bordir</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col md:flex-row">
    <aside class="w-full md:w-64 bg-slate-900 text-white flex-shrink-0">
        <div class="p-5 border-b border-slate-800">
            <h1 class="font-bold text-lg text-amber-400">Sahabat Jaya Admin</h1>
            <p class="text-xs text-slate-400">Bordir Komputer & Konveksi</p>
        </div>
        <nav class="p-4 space-y-2 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 rounded {{ request()->routeIs('admin.dashboard') ? 'bg-blue-700 font-semibold' : 'hover:bg-slate-800' }}">📊 Dashboard</a>
            <a href="{{ route('admin.products.index') }}" class="block px-4 py-2.5 rounded {{ request()->routeIs('admin.products.*') ? 'bg-blue-700 font-semibold' : 'hover:bg-slate-800' }}">👕 Kelola Produk</a>
            <a href="{{ route('admin.orders.index') }}" class="block px-4 py-2.5 rounded {{ request()->routeIs('admin.orders.*') ? 'bg-blue-700 font-semibold' : 'hover:bg-slate-800' }}">📦 Daftar Pesanan</a>
            <a href="{{ route('home') }}" target="_blank" class="block px-4 py-2.5 rounded hover:bg-slate-800 text-slate-300">🌐 Lihat Website</a>
            <form action="{{ route('logout') }}" method="POST" class="pt-4 border-t border-slate-800">
                {{ csrf_field() }}
                <button type="submit" class="w-full text-left px-4 py-2.5 rounded text-red-400 hover:bg-slate-800">🚪 Logout</button>
            </form>
        </nav>
    </aside>

    <main class="flex-grow p-6">
        @if(session('success'))
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>