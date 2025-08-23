<?php

namespace App\Models\Tenant;

use Hyn\Tenancy\Traits\UsesTenantConnection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class RoleHasPermission
 *
 * @package App\Models\Tenant
 * @property int $id
 * @property int $role_id
 * @property string $permission_slug
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property-read Role $role
 * @method static Builder|RoleHasPermission whereRole($roleId)
 * @method static Builder|RoleHasPermission wherePermission($permissionSlug)
 */
class RoleHasPermission extends Model
{
    use UsesTenantConnection;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'role_has_permissions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'role_id',
        'permission_slug',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'role_id' => 'integer',
    ];

    /**
     * Relación con el rol
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Scope para filtrar por rol
     *
     * @param Builder $query
     * @param int $roleId
     * @return Builder
     */
    public function scopeWhereRole(Builder $query, $roleId)
    {
        return $query->where('role_id', $roleId);
    }

    /**
     * Scope para filtrar por permiso
     *
     * @param Builder $query
     * @param string $permissionSlug
     * @return Builder
     */
    public function scopeWherePermission(Builder $query, $permissionSlug)
    {
        return $query->where('permission_slug', $permissionSlug);
    }

    /**
     * Obtener todos los permisos únicos del sistema
     *
     * @return \Illuminate\Support\Collection
     */
    public static function getAllPermissions()
    {
        return static::distinct()
            ->pluck('permission_slug')
            ->sort()
            ->values();
    }

    /**
     * Obtener permisos agrupados por rol
     *
     * @return \Illuminate\Support\Collection
     */
    public static function getPermissionsByRole()
    {
        return static::with('role')
            ->get()
            ->groupBy('role.name')
            ->map(function ($permissions) {
                return $permissions->pluck('permission_slug')->sort()->values();
            });
    }

    /**
     * Verificar si existe una combinación rol-permiso
     *
     * @param int $roleId
     * @param string $permissionSlug
     * @return bool
     */
    public static function exists($roleId, $permissionSlug)
    {
        return static::whereRole($roleId)
            ->wherePermission($permissionSlug)
            ->exists();
    }

    /**
     * Crear relación rol-permiso si no existe
     *
     * @param int $roleId
     * @param string $permissionSlug
     * @return RoleHasPermission
     */
    public static function createIfNotExists($roleId, $permissionSlug)
    {
        return static::firstOrCreate([
            'role_id' => $roleId,
            'permission_slug' => $permissionSlug,
        ]);
    }
}
