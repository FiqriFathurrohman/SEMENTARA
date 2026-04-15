<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPageAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $page  (Nama kunci akses, misal: 'finance', 'absensi')
     */
    public function handle(Request $request, Closure $next, string $page): Response
    {
        // 1. Ambil data user yang sedang login
        $user = auth()->user();

        // 2. Jika tidak ada user login, tendang ke halaman login
        if (!$user) {
            return redirect()->route('login');
        }

        // 3. MASTER KEY (KEBAL KUNCI):
        // Jika User adalah Super Admin (via Spatie) ATAU Email Owner Master
        // Mereka bebas masuk halaman mana saja tanpa cek kolom 'access'
        if ($user->hasRole('super_admin') || $user->email === 'Genz@fizacore.com') {
            return $next($request);
        }

        // 4. CEK AKSES UNTUK USER BIASA:
        // Ambil data array dari kolom 'access' di tabel users
        // Pastikan di Model User sudah ada protected $casts = ['access' => 'array'];
        $allowedPages = $user->access ?? [];

        // 5. LOGIC PENUNCIAN:
        // Jika nama halaman ($page) tidak ada di dalam daftar yang diizinkan ($allowedPages)
        if (!in_array($page, $allowedPages)) {
            // Maka lempar error 403 Forbidden
            abort(403, 'AKSES TERKUNCI: Halaman ' . strtoupper($page) . ' tidak diizinkan untuk akun Anda.');
        }

        // Jika ada di dalam array, maka izinkan lanjut ke halaman tersebut
        return $next($request);
    }
}