<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class CheckClient {
    public function handle(Request $request, Closure $next): Response {
        if ($request->header('X-Lab-Client') !== 'classroom') {
            return response()->json(['message'=>'Client header required'],400);
        }
        return $next($request);
    }
}
