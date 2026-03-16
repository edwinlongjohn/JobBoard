<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApprovedEmployer
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Admins bypass all employer restrictions
        if ($request->user() && $request->user()->role === 'admin') {
            return $next($request);
        }

        if ($request->user() && $request->user()->role === 'employer' && !$request->user()->is_approved) {
            return redirect()->route('applications.seeker')->with('error', 'Your employer account is pending approval.');
        }

        return $next($request);
    }
}
