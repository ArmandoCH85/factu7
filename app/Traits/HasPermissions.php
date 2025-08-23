<?php

namespace App\Traits;

/**
 * Trait para agregar funcionalidades de permisos al modelo User
 * 
 * Este trait debe ser usado en el modelo User para agregar los métodos
 * necesarios para el sistema de permisos
 */
trait HasPermissions
{
    /**
     * Verificar si el usuario tiene un permiso específico
     *
     * @param string $permission
     * @return bool
     */
    public function hasPermission(string $permission): bool
    {
        // Si no tiene rol asignado, no tiene permisos
        if (!$this->role) {
            return false;
        }

        // Verificar si el rol tiene el permiso
        return $this->role->hasPermission($permission);
    }

    /**
     * Verificar si el usuario tiene alguno de los permisos especificados
     *
     * @param array $permissions
     * @return bool
     */
    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Verificar si el usuario tiene todos los permisos especificados
     *
     * @param array $permissions
     * @return bool
     */
    public function hasAllPermissions(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if (!$this->hasPermission($permission)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Obtener todos los permisos del usuario
     *
     * @return array
     */
    public function getPermissionSlugs(): array
    {
        if (!$this->role) {
            return [];
        }

        return $this->role->getPermissionSlugs();
    }

    /**
     * Verificar si el usuario está activo
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return !$this->locked;
    }

    /**
     * Verificar si el usuario puede gestionar usuarios
     *
     * @return bool
     */
    public function canManageUsers(): bool
    {
        return $this->hasAnyPermission([
            'users.create',
            'users.update',
            'users.delete'
        ]);
    }

    /**
     * Verificar si el usuario puede gestionar la organización
     *
     * @return bool
     */
    public function canManageOrganization(): bool
    {
        return $this->hasAnyPermission([
            'organization.create',
            'organization.update',
            'organization.delete'
        ]);
    }

    /**
     * Verificar si el usuario puede gestionar roles
     *
     * @return bool
     */
    public function canManageRoles(): bool
    {
        return $this->hasAnyPermission([
            'roles.create',
            'roles.update',
            'roles.delete'
        ]);
    }


}
