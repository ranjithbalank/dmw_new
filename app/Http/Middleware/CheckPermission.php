<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $permission)
    {
        $user = $request->user();

        // Get scope from route parameters or user's default
        $unitId = $request->route('unit')?->id ?? $user->unit_id;
        $departmentId = $request->route('department')?->id ?? $user->department_id;

        if (!$user->hasPermissionTo($permission, $unitId, $departmentId)) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
