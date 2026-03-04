<?php

namespace App\Http\Middleware;

use App\Models\Organization;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OrganizationMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $slug = null;

        // 1. Try subdomain: acme.guardapp.com → slug = 'acme'
        $host     = $request->getHost();
        $appHost  = config('app.base_domain', parse_url(config('app.url'), PHP_URL_HOST));

        if ($appHost && str_ends_with($host, '.' . $appHost)) {
            $slug = str($host)->before('.' . $appHost)->toString();
        }

        // 2. Fall back to route parameter {org_slug}
        if (! $slug) {
            $slug = $request->route('org_slug');
        }

        if (! $slug) {
            abort(404, 'Organization not found.');
        }

        $organization = Organization::where('slug', $slug)
            ->where('status', 'active')
            ->first();

        if (! $organization) {
            abort(404, 'Organization not found or suspended.');
        }

        // Bind to service container so models, controllers, views can access it
        app()->instance('currentOrganization', $organization);

        // Also share with all Blade views
        view()->share('currentOrg', $organization);

        return $next($request);
    }
}
