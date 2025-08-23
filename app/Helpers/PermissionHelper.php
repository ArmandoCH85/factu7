<?php

namespace App\Helpers;

use App\Models\Tenant\Role;
use App\Models\Tenant\RoleHasPermission;
use Illuminate\Support\Collection;

/**
 * Class PermissionHelper
 * 
 * Helper para gestionar permisos del sistema
 * 
 * @package App\Helpers
 */
class PermissionHelper
{
    /**
     * Obtener todos los permisos disponibles agrupados por módulo
     *
     * @return array
     */
    public static function getAvailablePermissions(): array
    {
        $permissions = config('permissions.permissions', []);
        $result = [];

        foreach ($permissions as $module => $modulePermissions) {
            $result[] = [
                'module' => $module,
                'module_name' => config("permissions.module_names.{$module}", ucfirst($module)),
                'permissions' => collect($modulePermissions)->map(function ($description, $slug) {
                    return [
                        'slug' => $slug,
                        'action' => explode('.', $slug)[1] ?? '',
                        'description' => $description,
                    ];
                })->values()->toArray()
            ];
        }

        return $result;
    }

    /**
     * Obtener permisos por módulo específico
     *
     * @param string $module
     * @return array
     */
    public static function getPermissionsByModule(string $module): array
    {
        $permissions = config("permissions.permissions.{$module}", []);
        
        return collect($permissions)->map(function ($description, $slug) {
            return [
                'slug' => $slug,
                'action' => explode('.', $slug)[1] ?? '',
                'description' => $description,
            ];
        })->values()->toArray();
    }

    /**
     * Verificar si un permiso es crítico
     *
     * @param string $permission
     * @return bool
     */
    public static function isCriticalPermission(string $permission): bool
    {
        $criticalPermissions = config('permissions.critical_permissions', []);
        return in_array($permission, $criticalPermissions);
    }

    /**
     * Verificar si un nombre de rol está reservado
     *
     * @param string $roleName
     * @return bool
     */
    public static function isReservedRoleName(string $roleName): bool
    {
        $reservedNames = config('permissions.reserved_role_names', []);
        return in_array(strtolower($roleName), array_map('strtolower', $reservedNames));
    }

    /**
     * Obtener permisos por defecto para un tipo de usuario
     *
     * @param string $userType
     * @return array
     */
    public static function getDefaultPermissions(string $userType): array
    {
        return config("permissions.default_permissions.{$userType}", []);
    }

    /**
     * Obtener permisos de un grupo predefinido
     *
     * @param string $groupName
     * @return array
     */
    public static function getPermissionGroup(string $groupName): array
    {
        $group = config("permissions.permission_groups.{$groupName}", []);
        
        // Si es super_admin, devolver todos los permisos
        if ($groupName === 'super_admin') {
            return static::getAllPermissionSlugs();
        }
        
        return $group;
    }

    /**
     * Obtener todos los slugs de permisos disponibles
     *
     * @return array
     */
    public static function getAllPermissionSlugs(): array
    {
        $permissions = config('permissions.permissions', []);
        $slugs = [];

        foreach ($permissions as $modulePermissions) {
            $slugs = array_merge($slugs, array_keys($modulePermissions));
        }

        return $slugs;
    }

    /**
     * Validar formato de permiso
     *
     * @param string $permission
     * @return bool
     */
    public static function isValidPermissionFormat(string $permission): bool
    {
        return preg_match('/^[a-z_]+\.[a-z_]+$/', $permission);
    }

    /**
     * Obtener descripción de un permiso
     *
     * @param string $permission
     * @return string
     */
    public static function getPermissionDescription(string $permission): string
    {
        $permissions = config('permissions.permissions', []);
        
        foreach ($permissions as $modulePermissions) {
            if (isset($modulePermissions[$permission])) {
                return $modulePermissions[$permission];
            }
        }

        // Si no se encuentra, generar descripción automática
        $parts = explode('.', $permission);
        if (count($parts) === 2) {
            $module = config("permissions.module_names.{$parts[0]}", ucfirst($parts[0]));
            $action = config("permissions.action_names.{$parts[1]}", ucfirst($parts[1]));
            return "{$action} {$module}";
        }

        return $permission;
    }

    /**
     * Sincronizar permisos de un rol
     *
     * @param int $roleId
     * @param array $permissions
     * @return bool
     */
    public static function syncRolePermissions(int $roleId, array $permissions): bool
    {
        try {
            // Validar que todos los permisos sean válidos
            $validPermissions = static::getAllPermissionSlugs();
            $invalidPermissions = array_diff($permissions, $validPermissions);
            
            if (!empty($invalidPermissions)) {
                throw new \InvalidArgumentException('Permisos inválidos: ' . implode(', ', $invalidPermissions));
            }

            // Eliminar permisos existentes
            RoleHasPermission::where('role_id', $roleId)->delete();

            // Agregar nuevos permisos
            $data = array_map(function ($permission) use ($roleId) {
                return [
                    'role_id' => $roleId,
                    'permission_slug' => $permission,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }, $permissions);

            if (!empty($data)) {
                RoleHasPermission::insert($data);
            }

            return true;
        } catch (\Exception $e) {
            \Log::error('Error syncing role permissions: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Crear rol con permisos
     *
     * @param string $name
     * @param string $description
     * @param array $permissions
     * @return Role|null
     */
    public static function createRoleWithPermissions(string $name, string $description, array $permissions): ?Role
    {
        try {
            // Verificar que el nombre no esté reservado
            if (static::isReservedRoleName($name)) {
                throw new \InvalidArgumentException('El nombre del rol está reservado');
            }

            // Crear el rol
            $role = Role::create([
                'name' => $name,
                'description' => $description,
            ]);

            // Asignar permisos
            if (!empty($permissions)) {
                static::syncRolePermissions($role->id, $permissions);
            }

            return $role;
        } catch (\Exception $e) {
            \Log::error('Error creating role with permissions: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Obtener estadísticas de permisos
     *
     * @return array
     */
    public static function getPermissionStatistics(): array
    {
        $totalPermissions = count(static::getAllPermissionSlugs());
        $totalRoles = Role::count();
        $totalAssignments = RoleHasPermission::count();
        
        $moduleStats = [];
        $permissions = config('permissions.permissions', []);
        
        foreach ($permissions as $module => $modulePermissions) {
            $moduleStats[$module] = [
                'name' => config("permissions.module_names.{$module}", ucfirst($module)),
                'total_permissions' => count($modulePermissions),
                'assigned_count' => RoleHasPermission::where('permission_slug', 'like', $module . '.%')->count(),
            ];
        }

        return [
            'total_permissions' => $totalPermissions,
            'total_roles' => $totalRoles,
            'total_assignments' => $totalAssignments,
            'modules' => $moduleStats,
            'most_used_permissions' => static::getMostUsedPermissions(5),
            'least_used_permissions' => static::getLeastUsedPermissions(5),
        ];
    }

    /**
     * Obtener permisos más utilizados
     *
     * @param int $limit
     * @return array
     */
    public static function getMostUsedPermissions(int $limit = 10): array
    {
        return RoleHasPermission::select('permission_slug')
            ->selectRaw('COUNT(*) as usage_count')
            ->groupBy('permission_slug')
            ->orderByDesc('usage_count')
            ->limit($limit)
            ->get()
            ->map(function ($item) {
                return [
                    'permission' => $item->permission_slug,
                    'description' => static::getPermissionDescription($item->permission_slug),
                    'usage_count' => $item->usage_count,
                ];
            })
            ->toArray();
    }

    /**
     * Obtener permisos menos utilizados
     *
     * @param int $limit
     * @return array
     */
    public static function getLeastUsedPermissions(int $limit = 10): array
    {
        $allPermissions = static::getAllPermissionSlugs();
        $usedPermissions = RoleHasPermission::select('permission_slug')
            ->selectRaw('COUNT(*) as usage_count')
            ->groupBy('permission_slug')
            ->orderBy('usage_count')
            ->limit($limit)
            ->get();

        $unusedPermissions = array_diff($allPermissions, $usedPermissions->pluck('permission_slug')->toArray());

        $result = [];
        
        // Agregar permisos no utilizados
        foreach (array_slice($unusedPermissions, 0, $limit) as $permission) {
            $result[] = [
                'permission' => $permission,
                'description' => static::getPermissionDescription($permission),
                'usage_count' => 0,
            ];
        }

        // Completar con permisos menos utilizados si es necesario
        if (count($result) < $limit) {
            $remaining = $limit - count($result);
            foreach ($usedPermissions->take($remaining) as $item) {
                $result[] = [
                    'permission' => $item->permission_slug,
                    'description' => static::getPermissionDescription($item->permission_slug),
                    'usage_count' => $item->usage_count,
                ];
            }
        }

        return $result;
    }
}
