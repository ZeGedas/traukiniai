<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsWorker
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->role !== 'worker') {
            abort(403, 'Tik darbuotojas gali pasiekti šį puslapį.');
        }

        return $next($request);
    }
}
