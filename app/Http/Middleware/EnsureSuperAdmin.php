<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    /**
     * Maps route names to their permission key.
     * Routes not listed here are accessible to all super_admins (e.g. dashboard).
     */
    private const ROUTE_PERMISSION_MAP = [
        'admin.admins'      => 'admins',
        'admin.bookings'    => 'bookings',
        'admin.users'       => 'users',
        'admin.areas'       => 'areas',
        'admin.clusters'    => 'clusters',
        'admin.dive-spots'  => 'dive-spots',
        'admin.reports'     => 'reports',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user?->isSuperAdmin()) {
            abort(403, 'Akses admin ditolak.');
        }

        // Full admins (null permissions) bypass all checks
        if ($user->isFullAdmin()) {
            return $next($request);
        }

        // Check per-route permission
        $routeName = $request->route()?->getName();

        if ($routeName && isset(self::ROUTE_PERMISSION_MAP[$routeName])) {
            $permKey = self::ROUTE_PERMISSION_MAP[$routeName];

            if (! $user->hasAdminPermission($permKey)) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Anda tidak memiliki akses ke menu tersebut.');
            }
        }

        return $next($request);
    }
}
