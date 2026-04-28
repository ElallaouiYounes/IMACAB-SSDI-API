<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmployeeVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('X-Employee-Verification-Token');

        if (! $token || ! Cache::has('employee_verification_' . $token)) {
            return response()->json([
                'message' => 'Employee verification required.',
            ], 403);
        }

        return $next($request);
    }
}
