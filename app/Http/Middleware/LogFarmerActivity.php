<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogFarmerActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        Log::info('Farmer companion request', [
            'path' => $request->path(),
            'user_id' => $request->user()?->id,
        ]);

        return $next($request);
    }
}
