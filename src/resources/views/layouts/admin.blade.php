<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | FIZACORE</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
        }
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>
<body class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex-shrink-0 flex flex-col border-r border-slate-800">
        <div class="p-6">
            <div class="flex items-center gap-3 text-white">
                <div class="w-8 h-8 bg-indigo-500 rounded-lg flex items-center justify-center font-black">
                    F
                </div>
                <span class="text-xl font-bold tracking-tight">
                    FIZA<span class="text-indigo-400">ADMIN</span>
                </span>
            </div>
        </div>

        <nav class="flex-1 px-4 space-y-1">

            <!-- UTAMA -->
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest px-3 mb-2 mt-4">
                Utama
            </p>

            <!-- Dashboard Filament -->
            <a href="{{ \Filament\Pages\Dashboard::getUrl() }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-800 hover:text-white transition">
                <span class="text-lg">📊</span>
                Dashboard
            </a>

            <!-- KONTROL AKUN -->
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest px-3 mb-2 mt-6">
                Kontrol Akun
            </p>

            <!-- User Resource Filament -->
            <a href="{{ \App\Filament\Admin\Resources\UserResource::getUrl() }}"
               class="flex items-center gap-3 p-3 rounded-xl bg-indigo-600 text-white font-semibold">
                <span class="text-lg">👥</span>
                Kelola Pengguna
            </a>

            <!-- KEUANGAN -->
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest px-3 mb-2 mt-6">
                Keuangan & Laporan
            </p>

            <!-- Contoh halaman NON-Filament -->
            <a href="{{ url('/payroll') }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-800 hover:text-white transition">
                <span class="text-lg">💰</span>
                Rekap Gaji
            </a>

            <a href="#"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-800 hover:text-white transition">
                <span class="text-lg">📈</span>
                Laba Rugi
            </a>

        </nav>

        <!-- LOGOUT -->
        <div class="p-4 border-t border-slate-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 p-3 bg-red-500/10 text-red-500 rounded-xl font-bold hover:bg-red-500 hover:text-white transition">
                    Keluar Sistem
                </button>
            </form>
        </div>
    </aside>

    <!-- CONTENT -->
    <div class="flex-1 flex flex-col overflow-hidden">

        <!-- HEADER -->
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-8">
            <div class="text-sm font-medium text-slate-500">
                Panel Kendali / @yield('title')
            </div>

            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="text-xs font-bold text-slate-800">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-[10px] text-indigo-600 font-bold uppercase">
                        {{ auth()->user()->role ?? 'ADMIN' }}
                    </p>
                </div>
                <div class="w-10 h-10 bg-slate-100 rounded-full border border-slate-200"></div>
            </div>
        </header>

        <!-- MAIN -->
        <main class="flex-1 overflow-y-auto p-8">
            @yield('admin_content')
        </main>

    </div>

</body>
</html>
