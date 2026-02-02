<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $userId = auth()->id();

        $hasPermission = DB::table('role_permission')
            ->join('user_role', 'user_role.role_id', '=', 'role_permission.role_id')
            ->join('permissions', 'permissions.id', '=', 'role_permission.permission_id')
            ->where('user_role.user_id', $userId)
            ->where('permissions.kode_permission', $permission)
            ->where('role_permission.is_active', true)
            ->exists();

        if (!$hasPermission) {
            abort(403);
        }

        return $next($request);
    }
}
