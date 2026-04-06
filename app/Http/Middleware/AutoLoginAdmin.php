<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AutoLoginAdmin
{
    /**
     * Automatically authenticate the first admin user for admin routes.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            $admin = User::where('role', 'admin')->orderBy('id')->first();

            if (!$admin) {
                abort(403, 'Akun admin belum tersedia.');
            }

            Auth::login($admin);
            $request->session()->regenerate();
        }

        return $next($request);
    }
}
