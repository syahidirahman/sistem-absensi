<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (! Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect('/login');
        }

        $user = Auth::user();

        if (! $user->is_active) {
            $loginPath = $user->isPegawai() ? '/pegawai/login' : '/login';
            $errorField = $user->isPegawai() ? 'nip' : 'email';

            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Akun Anda dinonaktifkan. Hubungi admin.'], 403);
            }

            return redirect($loginPath)->withErrors([
                $errorField => 'Akun Anda dinonaktifkan. Hubungi admin.',
            ]);
        }

        if (in_array($user->role, $roles, true)) {
            return $next($request);
        }

        abort(403, 'Unauthorized access.');
    }
}
