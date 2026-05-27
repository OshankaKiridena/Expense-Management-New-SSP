<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect('/admin/login');
        }

        if (Auth::user()->role !== 'admin') {
            return redirect('/user/dashboard');
        }

        if (!session()->has('admin_logged_in')) {
            session()->put('admin_logged_in', true);
        }

        return $next($request);
    }
}