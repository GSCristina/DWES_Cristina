<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
class AuditApi {
    public function handle(Request $request, Closure $next): Response {
        Log::info('ComicLibrary request',['method'=>$request->method(),'path'=>$request->path()]);
        $response = $next($request);
        $response->headers->set('X-Lab-App','ComicLibrary');
        return $response;
    }
}