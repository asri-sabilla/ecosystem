<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('login')->withErrors(['email' => 'Silakan login sebagai admin terlebih dahulu.']);
        }

        if ($request->user()->email !== 'admin@gmail.com') {
            return redirect()->route('shop.index')->with('error', 'Akses admin hanya untuk akun admin.');
        }

        return $next($request);
    }
}
