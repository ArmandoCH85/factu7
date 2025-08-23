<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;

/**
 * Class PermissionMiddleware
 * 
 * Middleware para verificar permisos de usuario en rutas protegidas
 * 
 * @package App\Http\Middleware
 */
class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $permission
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $permission)
    {
        // Verificar que el usuario esté autenticado
        if (!Auth::check()) {
            return $this->unauthorizedResponse($request, 'Usuario no autenticado');
        }

        $user = Auth::user();

        // Verificar que el usuario tenga el permiso requerido
        if (!$user->hasPermission($permission)) {
            return $this->forbiddenResponse($request, $permission);
        }

        // Verificar que el usuario esté activo
        if (!$user->isActive()) {
            return $this->forbiddenResponse($request, null, 'Usuario inactivo');
        }

        // Log de acceso para auditoría
        $this->logAccess($user, $permission, $request);

        return $next($request);
    }

    /**
     * Respuesta para usuario no autenticado
     *
     * @param Request $request
     * @param string $message
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    protected function unauthorizedResponse(Request $request, string $message = 'No autorizado')
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => $message,
                'error_code' => 'UNAUTHORIZED',
                'redirect' => route('login')
            ], 401);
        }

        return redirect()->route('login')->with('error', $message);
    }

    /**
     * Respuesta para usuario sin permisos
     *
     * @param Request $request
     * @param string|null $permission
     * @param string|null $customMessage
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    protected function forbiddenResponse(Request $request, ?string $permission = null, ?string $customMessage = null)
    {
        $message = $customMessage ?? "No tienes permisos para acceder a esta funcionalidad";
        
        if ($permission) {
            $message .= " (Permiso requerido: {$permission})";
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => $message,
                'error_code' => 'FORBIDDEN',
                'required_permission' => $permission,
                'user_permissions' => Auth::user()->getPermissionSlugs()
            ], 403);
        }

        return redirect()->back()->with('error', $message);
    }

    /**
     * Registrar acceso para auditoría
     *
     * @param \App\Models\Tenant\User $user
     * @param string $permission
     * @param Request $request
     * @return void
     */
    protected function logAccess($user, string $permission, Request $request): void
    {
        try {
            // Solo registrar en producción o si está habilitado el logging de permisos
            if (config('app.env') === 'production' || config('permissions.log_access', false)) {
                \Log::info('Permission Access', [
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'permission' => $permission,
                    'route' => $request->route() ? $request->route()->getName() : null,
                    'method' => $request->method(),
                    'url' => $request->url(),
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'timestamp' => now()->toISOString()
                ]);
            }
        } catch (\Exception $e) {
            // No fallar si el logging falla
            \Log::error('Error logging permission access: ' . $e->getMessage());
        }
    }
}
