<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        if (Auth::check()) {
            // Redirect based on role
            $user = Auth::user();
            return redirect()->to(match($user->role) {
                'admin' => '/admin/dashboard',
                'operator' => '/operator/dashboard',
                default => '/user/dashboard',
            });
        }

        return $next($request);
    }
}