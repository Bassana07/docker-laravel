<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Visit;

class LogVisitor
{
    public function handle(Request $request, Closure $next)
    {
        // Vérifie si l'IP est déjà enregistrée aujourd'hui
        $visitorIp = $request->ip();
        $today = now()->format('Y-m-d');

        if (!Visit::where('visitor_ip', $visitorIp)->whereDate('visited_at', $today)->exists()) {
            Visit::create([
                'visitor_ip' => $visitorIp,
                'visited_at' => now(),
            ]);
        }

        return $next($request);
    }
}
