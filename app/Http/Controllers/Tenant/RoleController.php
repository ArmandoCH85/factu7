<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\RoleRequest;
use App\Models\Tenant\Role;
use App\Models\Tenant\RoleHasPermission;
use App\Helpers\PermissionHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

/**
 * Class RoleController
 * 
 * Controlador para gestionar roles y permisos del sistema
 * 
 * @package App\Http\Controllers\Tenant
 */
class RoleController extends Controller
{
    /**
     * Constructor del controlador
     */
    public function __construct()
    {
        $this->middleware('auth');
        // $this->middleware('tenant'); // Middleware no existe - removido
    }

    /**
     * Obtener todos los roles
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Role::with(['permissions'])
                         ->orderBy('name');

            // Filtrar por nombre si se especifica
            if ($request->has('search')) {
                $search = $request->get('search');
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            }

            $roles = $query->get();

            // Transformar datos para respuesta
            $rolesData = $roles->map(function ($role) {
                return [
                    'id' => $role->id,
                    'name' => $role->name,
                    'description' => $role->description,
                    'users_count' => $role->getUsersCount(),
                    'permissions_count' => $role->permissions->count(),
                    'permissions' => $role->getPermissionSlugs(),
                    'has_users' => $role->hasUsers(),
                    'created_at' => $role->created_at->format('Y-m-d H:i:s'),
                    'updated_at' => $role->updated_at->format('Y-m-d H:i:s'),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $rolesData,
                'message' => 'Roles obtenidos exitosamente'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los roles: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear o actualizar un rol
     *
     * @param RoleRequest $request
     * @param int|null $id
     * @return JsonResponse
     */
    public function store(RoleRequest $request, $id = null): JsonResponse
    {
        try {
            $data = $request->validated();
            $permissions = $data['permissions'] ?? [];
            unset($data['permissions']);

            if ($id) {
                // Actualizar rol existente
                $role = Role::findOrFail($id);
                $role->update($data);
                $message = 'Rol actualizado exitosamente';
            } else {
                // Crear nuevo rol
                $role = Role::create($data);
                $message = 'Rol creado exitosamente';
            }

            // Sincronizar permisos
            if (!empty($permissions)) {
                $role->syncPermissions($permissions);
            }

            // Cargar relaciones para respuesta
            $role->load(['permissions']);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $role->id,
                    'name' => $role->name,
                    'description' => $role->description,
                    'users_count' => $role->getUsersCount(),
                    'permissions_count' => $role->permissions->count(),
                    'permissions' => $role->getPermissionSlugs(),
                ],
                'message' => $message
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar el rol: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar un rol
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        try {
            $role = Role::findOrFail($id);

            // Verificar si tiene usuarios asignados
            if ($role->hasUsers()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede eliminar un rol que tiene usuarios asignados.'
                ], 422);
            }

            $roleName = $role->name;
            $role->delete();

            return response()->json([
                'success' => true,
                'message' => "Rol '{$roleName}' eliminado exitosamente"
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el rol: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener un rol específico con sus permisos
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        try {
            $role = Role::with(['permissions'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $role->id,
                    'name' => $role->name,
                    'description' => $role->description,
                    'users_count' => $role->getUsersCount(),
                    'permissions_count' => $role->permissions->count(),
                    'permissions' => $role->getPermissionSlugs(),
                    'has_users' => $role->hasUsers(),
                    'created_at' => $role->created_at->format('Y-m-d H:i:s'),
                    'updated_at' => $role->updated_at->format('Y-m-d H:i:s'),
                ],
                'message' => 'Rol obtenido exitosamente'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el rol: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener roles para select/dropdown
     *
     * @return JsonResponse
     */
    public function getRolesForSelect(): JsonResponse
    {
        try {
            $roles = Role::getForSelect();

            return response()->json([
                'success' => true,
                'data' => $roles,
                'message' => 'Roles para select obtenidos exitosamente'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los roles: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener todos los permisos disponibles en el sistema
     *
     * @return JsonResponse
     */
    public function getAvailablePermissions(): JsonResponse
    {
        try {
            $permissions = PermissionHelper::getAvailablePermissions();

            return response()->json([
                'success' => true,
                'data' => $permissions,
                'message' => 'Permisos disponibles obtenidos exitosamente'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los permisos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Asignar permisos a un rol
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function assignPermissions(Request $request, $id): JsonResponse
    {
        try {
            $request->validate([
                'permissions' => 'required|array',
                'permissions.*' => 'required|string',
            ]);

            $role = Role::findOrFail($id);
            $permissions = $request->get('permissions');

            $role->syncPermissions($permissions);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $role->id,
                    'name' => $role->name,
                    'permissions' => $role->getPermissionSlugs(),
                    'permissions_count' => count($permissions),
                ],
                'message' => 'Permisos asignados exitosamente'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al asignar permisos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener estadísticas de roles
     *
     * @return JsonResponse
     */
    public function getStatistics(): JsonResponse
    {
        try {
            $totalRoles = Role::count();
            $rolesWithUsers = Role::has('users')->count();
            $rolesWithoutUsers = $totalRoles - $rolesWithUsers;
            $totalPermissions = RoleHasPermission::distinct('permission_slug')->count();

            $rolesByPermissions = Role::withCount('permissions')
                                     ->orderBy('permissions_count', 'desc')
                                     ->limit(5)
                                     ->get()
                                     ->map(function ($role) {
                                         return [
                                             'name' => $role->name,
                                             'permissions_count' => $role->permissions_count,
                                         ];
                                     });

            return response()->json([
                'success' => true,
                'data' => [
                    'total_roles' => $totalRoles,
                    'roles_with_users' => $rolesWithUsers,
                    'roles_without_users' => $rolesWithoutUsers,
                    'total_permissions' => $totalPermissions,
                    'roles_by_permissions' => $rolesByPermissions,
                ],
                'message' => 'Estadísticas obtenidas exitosamente'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estadísticas: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener descripción legible de un permiso
     *
     * @param string $permission
     * @return string
     */
    private function getPermissionDescription($permission): string
    {
        $descriptions = [
            // Documentos
            'documents.create' => 'Crear documentos',
            'documents.read' => 'Ver documentos',
            'documents.update' => 'Editar documentos',
            'documents.delete' => 'Eliminar documentos',
            'documents.send' => 'Enviar documentos a SUNAT',
            
            // Usuarios
            'users.create' => 'Crear usuarios',
            'users.read' => 'Ver usuarios',
            'users.update' => 'Editar usuarios',
            'users.delete' => 'Eliminar usuarios',
            
            // Productos
            'items.create' => 'Crear productos',
            'items.read' => 'Ver productos',
            'items.update' => 'Editar productos',
            'items.delete' => 'Eliminar productos',
            
            // Clientes
            'customers.create' => 'Crear clientes',
            'customers.read' => 'Ver clientes',
            'customers.update' => 'Editar clientes',
            'customers.delete' => 'Eliminar clientes',
            
            // Reportes
            'reports.read' => 'Ver reportes',
            'reports.export' => 'Exportar reportes',
            
            // Inventario
            'inventory.create' => 'Crear movimientos de inventario',
            'inventory.read' => 'Ver inventario',
            'inventory.update' => 'Actualizar stock',
            'inventory.delete' => 'Eliminar movimientos',
            
            // Compras
            'purchases.create' => 'Crear compras',
            'purchases.read' => 'Ver compras',
            'purchases.update' => 'Editar compras',
            'purchases.delete' => 'Eliminar compras',
            
            // Configuración
            'settings.read' => 'Ver configuración',
            'settings.update' => 'Modificar configuración',
        ];

        return $descriptions[$permission] ?? ucfirst(str_replace(['.', '_'], [' - ', ' '], $permission));
    }
}
