<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckProfil
{
    public function handle($request, Closure $next, ...$profils)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        if (!in_array(Auth::user()->profil, $profils)) {
            abort(403, 'Accès non autorisé.');
        }

        return $next($request);
    }
}