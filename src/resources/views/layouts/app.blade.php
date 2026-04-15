<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset('assets/Logo.png') }}">

    <title>FIZACORE CRM - @yield('title')</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --p-brand: #6366f1; 
            --p-dark: #000000;
            --p-bg: #f0f2f5;
            --p-surface: #ffffff;
            --sidebar-width: 280px;
            --p-locked: #94a3b8;
        }

        * { box-sizing: border-box; -webkit-font-smoothing: antialiased; }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--p-bg);
            color: var(--p-dark);
            overflow-x: hidden;
        }

        /* ================= SIDEBAR NEO-BRUTALISM ================= */
        .sidebar {
            position: fixed; top: 20px; left: 20px; bottom: 20px;
            width: var(--sidebar-width);
            background: var(--p-surface);
            border: 4px solid var(--p-dark);
            border-radius: 24px;
            padding: 30px 20px;
            display: flex; flex-direction: column;
            z-index: 1000;
            box-shadow: 10px 10px 0px var(--p-dark);
            overflow-y: auto; overflow-x: hidden;
        }

        .brand {
            display: flex; align-items: center; gap: 15px;
            padding: 0 10px; text-decoration: none; margin-bottom: 40px;
        }
        .brand span { font-size: 1.5rem; font-weight: 900; color: var(--p-dark); letter-spacing: -1.5px; }
        .brand-logo { width: 42px; height: 42px; border: 3px solid var(--p-dark); border-radius: 10px; background: var(--p-brand); padding: 4px; box-shadow: 3px 3px 0px var(--p-dark); }
        .brand-logo img { width: 100%; height: 100%; object-fit: contain; }

        .nav-label { font-size: 0.75rem; font-weight: 900; text-transform: uppercase; color: #94a3b8; margin: 25px 12px 10px; letter-spacing: 1px; }

        .sidebar nav { display: flex; flex-direction: column; gap: 8px; }
        
        .sidebar nav a {
            display: flex; align-items: center; gap: 12px; padding: 14px 16px; border-radius: 12px;
            text-decoration: none; color: var(--p-dark); font-weight: 800; font-size: 14px;
            border: 2px solid transparent; transition: all 0.2s;
        }
        .sidebar nav a i { width: 20px; height: 20px; stroke-width: 3; }
        
        .sidebar nav a:hover:not(.locked) {
            background: #f8fafc; border: 2px solid var(--p-dark);
            transform: translate(-3px, -3px); box-shadow: 4px 4px 0px var(--p-dark);
        }

        .sidebar nav a.active {
            background: var(--p-brand); color: #fff; border: 2px solid var(--p-dark);
            box-shadow: 4px 4px 0px var(--p-dark);
        }

        .sidebar nav a.locked {
            cursor: not-allowed;
            color: var(--p-locked);
            opacity: 0.6;
            background: #f1f5f9;
            border: 2px dashed var(--p-locked);
        }
        .sidebar nav a.locked i { color: var(--p-locked); }

        .logout-btn { margin-top: auto; padding-top: 20px; border-top: 3px solid var(--p-dark); }
        .logout-link { display: flex; align-items: center; gap: 12px; text-decoration: none; color: #ef4444; padding: 14px 16px; font-weight: 800; border-radius: 12px; }

        .main { margin-left: calc(var(--sidebar-width) + 40px); min-height: 100vh; padding: 20px; }
        .container { max-width: 1440px; margin: 0 auto; padding: 20px; }
    </style>
</head>
<body>

    @php
        $user = auth()->user();
        $access = $user->access ?? [];
        $isSuper = ($user->email === 'Genz@fizacore.com' || $user->hasRole('super_admin'));
    @endphp

    <aside class="sidebar">
        <a href="/" class="brand">
            <div class="brand-logo"><img src="{{ asset('assets/Logo.png') }}" alt="Logo"></div>
            <span>FIZACORE</span>
        </a>

        <nav>
            <div class="nav-label">KENDALI UTAMA</div>

            {{-- Dashboard --}}
            @php $hasDash = $isSuper || in_array('dashboard', $access); @endphp
            <a href="{{ $hasDash ? route('dashboard') : '#' }}" 
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }} {{ !$hasDash ? 'locked' : '' }}">
                <i data-lucide="{{ $hasDash ? 'layout-dashboard' : 'lock' }}"></i> 
                <span>Dashboard</span>
            </a>

            {{-- Absensi --}}
            @php $hasAbsen = $isSuper || in_array('absensi', $access); @endphp
            <a href="{{ $hasAbsen ? route('absensi.index') : '#' }}" 
               class="{{ request()->routeIs('absensi.*') ? 'active' : '' }} {{ !$hasAbsen ? 'locked' : '' }}">
                <i data-lucide="{{ $hasAbsen ? 'camera' : 'lock' }}"></i> 
                <span>Absensi Visual</span>
            </a>

            {{-- Payroll --}}
            @php $hasPayroll = $isSuper || in_array('payroll', $access); @endphp
            <a href="{{ $hasPayroll ? route('payroll') : '#' }}" 
               class="{{ request()->routeIs('payroll') ? 'active' : '' }} {{ !$hasPayroll ? 'locked' : '' }}">
                <i data-lucide="{{ $hasPayroll ? 'banknote' : 'lock' }}"></i> 
                <span>Hitung Gaji</span>
            </a>

            <div class="nav-label">ADMINISTRASI</div>

            {{-- Manajemen Akun --}}
            @if($isSuper)
            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i data-lucide="shield-check"></i> <span>Manajemen Akun</span>
            </a>
            @else
            <a href="#" class="locked"><i data-lucide="lock"></i> <span>Manajemen Akun</span></a>
            @endif

            {{-- DAFTAR BRAND --}}
            @php $hasBrand = $isSuper || in_array('brands', $access); @endphp
            <a href="{{ $hasBrand ? route('brands.index') : '#' }}" 
               class="{{ request()->routeIs('brands.*') ? 'active' : '' }} {{ !$hasBrand ? 'locked' : '' }}">
                <i data-lucide="{{ $hasBrand ? 'tag' : 'lock' }}"></i> 
                <span>Daftar Brand</span>
            </a>

            {{-- DAFTAR LABOR --}}
            @php $hasLabor = $isSuper || in_array('labors', $access); @endphp
            <a href="{{ $hasLabor ? route('labors.index') : '#' }}" 
               class="{{ request()->routeIs('labors.*') ? 'active' : '' }} {{ !$hasLabor ? 'locked' : '' }}">
                <i data-lucide="{{ $hasLabor ? 'wrench' : 'lock' }}"></i> 
                <span>Katalog Labor</span>
            </a>

            {{-- MANAJEMEN KEUANGAN (BARU) --}}
            @php $hasFinance = $isSuper || in_array('finance', $access); @endphp
            <a href="{{ $hasFinance ? route('finance.index') : '#' }}" 
               class="{{ request()->routeIs('finance.*') ? 'active' : '' }} {{ !$hasFinance ? 'locked' : '' }}">
                <i data-lucide="{{ $hasFinance ? 'pie-chart' : 'lock' }}"></i> 
                <span>Laporan Keuangan</span>
            </a>

            {{-- Database Teknisi --}}
            @php $hasTeknisi = $isSuper || in_array('technicians', $access); @endphp
            <a href="{{ $hasTeknisi ? route('technicians.index') : '#' }}" 
               class="{{ request()->routeIs('technicians.index') ? 'active' : '' }} {{ !$hasTeknisi ? 'locked' : '' }}">
                <i data-lucide="{{ $hasTeknisi ? 'users' : 'lock' }}"></i> 
                <span>Database Teknisi</span>
            </a>

            {{-- Catatan Hutang --}}
            @php $hasHutang = $isSuper || in_array('hutang', $access); @endphp
            <a href="{{ $hasHutang ? route('hutang') : '#' }}" 
               class="{{ request()->routeIs('hutang') ? 'active' : '' }} {{ !$hasHutang ? 'locked' : '' }}">
                <i data-lucide="{{ $hasHutang ? 'wallet' : 'lock' }}"></i> 
                <span>Catatan Hutang</span>
            </a>

            {{-- Inventaris Modal --}}
            @php $hasModal = $isSuper || in_array('modal', $access); @endphp
            <a href="{{ $hasModal ? route('modal') : '#' }}" 
               class="{{ request()->routeIs('modal') ? 'active' : '' }} {{ !$hasModal ? 'locked' : '' }}">
                <i data-lucide="{{ $hasModal ? 'package-search' : 'lock' }}"></i> 
                <span>Inventaris Modal</span>
            </a>
        </nav>

        <div class="logout-btn">
            <form action="{{ route('logout') }}" method="POST" id="logout-form" style="display: none;">@csrf</form>
            <a href="#" class="logout-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i data-lucide="log-out"></i> <span>Keluar Sistem</span>
            </a>
        </div>
    </aside>

    <main class="main">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>