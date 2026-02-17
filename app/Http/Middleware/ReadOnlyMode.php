<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ReadOnlyMode
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (! $user) return $next($request);

        $tables = config('permission.table_names', []);
        $rolesTable = $tables['roles'] ?? 'roles';
        $modelHasRolesTable = $tables['model_has_roles'] ?? 'model_has_roles';

        if (!Schema::hasTable($rolesTable) || !Schema::hasTable($modelHasRolesTable)) {
            return $next($request);
        }

        $readOnlyRoles = config('rbac.read_only_roles', ['Staff']);
        $writeMethods  = config('rbac.write_methods', ['POST', 'PUT', 'PATCH', 'DELETE']);

        try {
            $isReadOnlyRole = method_exists($user, 'hasAnyRole')
                ? $user->hasAnyRole($readOnlyRoles)
                : false;

            if ($isReadOnlyRole && in_array(strtoupper($request->method()), $writeMethods, true)) {
                abort(403, 'Read-only mode: action is not allowed.');
            }
        } catch (\Throwable $e) {
            return $next($request);
        }

        return $next($request);
    }
}
