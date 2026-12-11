<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sahabat Jaya Bordir Komputer & Konveksi')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen">
    <nav class="bg-blue-900 text-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="font-bold text-lg md:text-xl tracking-wide">
                🧵 Sahabat Jaya <span class="text-amber-400">Bordir & Konveksi</span>
            </a>
            <div class="space-x-4 text-sm">
                <a href="{{ route('home') }}#katalog" class="hover:text-amber-300">Katalog</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="bg-amber-500 text-slate-900 font-semibold px-3 py-1.5 rounded hover:bg-amber-400">Dashboard Admin</a>
                @else
                    <a href="{{ route('login') }}" class="text-blue-200 hover:text-white">Login Admin</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        @if(session('success'))
            <div class="max-w-5xl mx-auto mt-4 px-4">
                <div class="bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-slate-900 text-slate-400 text-center py-6 mt-12 text-sm">
        <p class="font-semibold text-white">Sahabat Jaya Bordir Komputer & Konveksi</p>
        <p class="mt-1">Spesialis Bordir Komputer Presisi, Kemeja PDH/PDL, Kaos Polo, Jaket & Atribut Custom.</p>
        <p class="mt-2 text-xs">&copy; {{ date('Y') }} Sahabat Jaya Bordir. All rights reserved.</p>
    </footer>
</body>
</html>