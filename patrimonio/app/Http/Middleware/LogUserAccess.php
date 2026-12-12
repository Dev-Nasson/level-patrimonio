<?php

namespace App\Http\Middleware;

use App\Support\AccessLogger;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogUserAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            $request->user()
            && $request->isMethod('GET')
            && !$request->expectsJson()
            && !$request->ajax()
            && !str_starts_with($request->path(), 'build/')
        ) {
            AccessLogger::log($request, 'page_view', 'Acesso à página');
        }

        return $response;
    }
}
