<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPermission
{
    /**
     * Vérifie que l'utilisateur authentifié possède AU MOINS UNE des permissions requises.
     * Usage dans les routes : middleware('permission:manage_products')
     *                     ou : middleware('permission:read_orders,read_assigned_deliveries')
     */
    public function handle(Request $request, Closure $next, string ...$permissions): mixed
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        foreach ($permissions as $perm) {
            if ($user->hasPermission($perm)) {
                return $next($request);
            }
        }

        return response()->json(['message' => 'Forbidden. Missing required permission.'], 403);
    }
}
