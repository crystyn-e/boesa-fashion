<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  mixed  ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // CEK APAKAH USER SUDAH LOGIN
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // CEK APAKAH ROLE USER SESUAI
        if (!in_array($user->peran, $roles)) {
            abort(403, 'Unauthorized access. Halaman ini hanya untuk ' . implode(' atau ', $roles));
        }

        return $next($request);
    }
}
