<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class EnsureUserHasAnyPermission
{
    /**
     * Bloqueia qualquer utilizador autenticado que NÃO tenha permissões atribuídas.
     * - SuperAdmin passa sempre.
     * - Se for API/JSON retorna 403 JSON.
     * - Se for web, redireciona para a página "Sem Permissão".
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        // Se não estiver autenticado, deixa o auth middleware tratar.
        if (!$user) {
            return $next($request);
        }

        // SuperAdmin: acesso total
        if (method_exists($user, 'hasRole') && $user->hasRole(User::ROLE_SUPER_ADMIN)) {
            return $next($request);
        }

        // Tem pelo menos uma permissão (direta ou via papéis)?
        $hasAnyPermission = false;

        try {
            if (method_exists($user, 'getAllPermissions')) {
                $hasAnyPermission = $user->getAllPermissions()->isNotEmpty();
            }
        } catch (\Throwable $e) {
            $hasAnyPermission = false;
        }

        if ($hasAnyPermission) {
            return $next($request);
        }

        // Sem permissões: bloquear
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Sem permissões atribuídas. Contacte o Administrador.'
            ], 403);
        }

        // Evita loop
        if ($request->route() && $request->route()->named('no-permission')) {
            return $next($request);
        }

        return redirect()->route('no-permission');
    }
}
