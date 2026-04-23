<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckDispatcher
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

    if ($request->user() && $request->user()->status === 'dispatcher') {
        return $next($request);
    }

    return response()->json([
        'message' => 'Доступ запрещен. Требуются права диспетчера.'
    ], 403);
    
    }
}
