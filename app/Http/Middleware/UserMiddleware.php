<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class UserMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::get('authenticated') || Session::get('user_type') !== 'user') {
            return redirect()->route('login')->with('error', 'Anda harus login sebagai user untuk mengakses halaman ini!');
        }

        return $next($request);
    }
}
