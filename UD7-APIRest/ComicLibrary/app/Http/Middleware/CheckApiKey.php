<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class CheckApiKey {
    public function handle(Request $request, Closure $next): Response {
        $key = config('lab.api_key');
        $provided = $request->header('X-API-Key');
        if (!is_string($key) || $key === '' || !is_string($provided) || !hash_equals($key,$provided)) {
            return response()->json(['message'=>'Invalid API key'],401);
        }
        return $next($request);
    }
}