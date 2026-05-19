<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFarmerProfileComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && ! $request->user()->farmerProfile && ! $request->routeIs('profile.*')) {
            return redirect()->route('profile.edit')->with('success', 'Complete your farmer profile first.');
        }

        return $next($request);
    }
}
