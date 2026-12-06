<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tài khoản bị khóa thì token cũ cũng không dùng được nữa.
 */
class CheckActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()->isActive()) {
            return response()->json(['message' => 'Tài khoản đã bị khóa.'], 403);
        }

        return $next($request);
    }
}
