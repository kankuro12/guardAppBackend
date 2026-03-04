<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Usage: ->middleware('role:org_admin,admin')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Cross-tenant protection: user must belong to the current org
        if (app()->bound('currentOrganization')) {
            $org = app('currentOrganization');
            if ($org && (int) $user->organization_id !== (int) $org->id) {
                abort(403, 'You do not belong to this organization.');
            }
        }

        // Role check
        if (! empty($roles) && ! in_array($user->role, $roles, true)) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
