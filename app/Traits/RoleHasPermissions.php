<?php

namespace App\Traits;

/**
 * Trait para agregar funcionalidades de permisos al modelo Role
 */
trait RoleHasPermissions
{
    /**
     * Verificar si el rol tiene un permiso específico
     *
     * @param string $permission
     * @return bool
     */
    public function hasPermission(string $permission): bool
    {
        return $this->permissions()->where('permission_slug', $permission)->exists();
    }

    /**
     * Obtener todos los permisos del rol
     *
     * @return array
     */
    public function getPermissionSlugs(): array
    {
        return $this->permissions()->pluck('permission_slug')->toArray();
    }

    /**
     * Verificar si el rol tiene usuarios asignados
     *
     * @return bool
     */
    public function hasUsers(): bool
    {
        return $this->users()->exists();
    }

    /**
     * Sincronizar permisos del rol
     *
     * @param array $permissions
     * @return void
     */
    public function syncPermissions(array $permissions): void
    {
        // Eliminar permisos existentes
        $this->permissions()->delete();

        // Agregar nuevos permisos
        foreach ($permissions as $permission) {
            $this->permissions()->create([
                'permission_slug' => $permission
            ]);
        }
    }

    /**
     * Agregar un permiso al rol
     *
     * @param string $permission
     * @return void
     */
    public function addPermission(string $permission): void
    {
        if (!$this->hasPermission($permission)) {
            $this->permissions()->create([
                'permission_slug' => $permission
            ]);
        }
    }

    /**
     * Remover un permiso del rol
     *
     * @param string $permission
     * @return void
     */
    public function removePermission(string $permission): void
    {
        $this->permissions()->where('permission_slug', $permission)->delete();
    }

    /**
     * Relación con los permisos
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function permissions()
    {
        return $this->hasMany(\App\Models\Tenant\RoleHasPermission::class);
    }

    /**
     * Relación con los usuarios
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function users()
    {
        return $this->hasMany(\App\Models\Tenant\User::class);
    }
}
