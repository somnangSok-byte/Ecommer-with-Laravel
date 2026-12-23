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
        $user = $request->user();

        if ($user && ! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $route = $request->is('admin', 'admin/*') ? 'admin.login' : 'login';

            return redirect()->route($route)
                ->withErrors(['email' => 'គណនីរបស់អ្នកត្រូវបានផ្អាក។ សូមទាក់ទង Admin។']);
        }

        return $next($request);
    }
}