<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MaintenanceMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
            $maintenance = \App\Models\Setting::where('key', 'maintenance_mode')->first();

            if ($maintenance && $maintenance->value == 1) {
             
                if (!auth()->check() || auth()->user()->role != 1) {
                   
                 
                    return response()->view('errors.maintenance', [], 503);
                }
            }
        }

        return $next($request);
    }
}
