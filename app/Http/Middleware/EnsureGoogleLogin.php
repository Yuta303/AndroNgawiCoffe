<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureGoogleLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('auth_provider') !== 'google') {
            return back()
                ->withErrors(['google' => 'Masuk menggunakan Google terlebih dahulu untuk membagikan resep.']);
        }

        return $next($request);
    }
}
