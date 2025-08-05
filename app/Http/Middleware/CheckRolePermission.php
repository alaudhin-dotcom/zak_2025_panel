<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;

class CheckRolePermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        $routeName = $request->route()->getName();
        // echo $routeName;
        // exit;
        $permission = Permission::where('name', $routeName)->first();

        $exemptRoutes = ['dashboard', '/'];   // by default after registration have to allow only the dashboard page.

        // If user is admin, allow access without checking permission
        if (in_array($routeName, $exemptRoutes) || $user->hasRole('Super Admin')) {
            return $next($request);
        }

        // If user is not admin, check if they have the specific permission
        if ($permission && $user->can($permission->name)) {
            return $next($request);
        }

        // If neither, abort with a 403 Unauthorized error
        abort(403, 'Unauthorized');
    }
}
