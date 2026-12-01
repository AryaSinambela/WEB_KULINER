<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && !$request->user()->is_aktif) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akun Anda sedang dinonaktifkan / diblokir oleh Administrator.',
                ], 403);
            }

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda sedang dinonaktifkan / diblokir oleh Administrator.']);
        }

        return $next($request);
    }
}
