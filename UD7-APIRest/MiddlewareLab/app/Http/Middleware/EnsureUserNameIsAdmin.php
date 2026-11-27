<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserNameIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->input('user');
        if ($user !== 'dwes') {
            return response()->json(['message' => 'Acceso denegado: solo el usuario dwes'], 403);
        }
        return $next($request);
    }
}