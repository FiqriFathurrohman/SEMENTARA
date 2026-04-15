<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final class CheckLogin
{
    public function handle(Request $request, Closure $next)
    {
        // Jika user BELUM login, paksa ke halaman login
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
