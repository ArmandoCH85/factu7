<?php

namespace App\Models\Tenant;

use Hyn\Tenancy\Traits\UsesTenantConnection;
use Illuminate\Database\Eloquent\Model;
use App\Traits\RoleHasPermissions;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class Role
 *
 * @package App\Models\Tenant
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|User[] $users
 * @property-read \Illuminate\Database\Eloquent\Collection|RoleHasPermission[] $permissions
 * @method static Builder|Role whereName($name)
 */
class Role extends Model
{
    use UsesTenantConnection;
    use RoleHasPermissions;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'roles';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Relación con los usuarios
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Relación con los permisos del rol
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function permissions()
    {
        return $this->hasMany(RoleHasPermission::class);
    }

    /**
     * Scope para buscar por nombre
     *
     * @param Builder $query
     * @param string $name
     * @return Builder
     */
    public function scopeWhereName(Builder $query, $name)
    {
        return $query->where('name', $name);
    }

    /**
     * Verificar si el rol tiene un permiso específico
     *
     * @param string $permissionSlug
     * @return bool
     */
    public function hasPermission($permissionSlug)
    {
        return $this->permissions()
            ->where('permission_slug', $permissionSlug)
            ->exists();
    }

    /**
     * Asignar un permiso al rol
     *
     * @param string $permissionSlug
     * @return RoleHasPermission
     */
    public function givePermission($permissionSlug)
    {
        if (!$this->hasPermission($permissionSlug)) {
            return $this->permissions()->create([
                'permission_slug' => $permissionSlug,
            ]);
        }

        return $this->permissions()
            ->where('permission_slug', $permissionSlug)
            ->first();
    }

    /**
     * Revocar un permiso del rol
     *
     * @param string $permissionSlug
     * @return bool
     */
    public function revokePermission($permissionSlug)
    {
        return $this->permissions()
            ->where('permission_slug', $permissionSlug)
            ->delete();
    }

    /**
     * Sincronizar permisos del rol
     *
     * @param array $permissionSlugs
     * @return void
     */
    public function syncPermissions(array $permissionSlugs)
    {
        // Eliminar permisos actuales
        $this->permissions()->delete();

        // Asignar nuevos permisos
        foreach ($permissionSlugs as $permissionSlug) {
            $this->givePermission($permissionSlug);
        }
    }

    /**
     * Obtener todos los permisos del rol como array
     *
     * @return array
     */
    public function getPermissionSlugs()
    {
        return $this->permissions()
            ->pluck('permission_slug')
            ->toArray();
    }

    /**
     * Verificar si el rol tiene usuarios asignados
     *
     * @return bool
     */
    public function hasUsers()
    {
        return $this->users()->count() > 0;
    }

    /**
     * Obtener el número de usuarios con este rol
     *
     * @return int
     */
    public function getUsersCount()
    {
        return $this->users()->count();
    }

    /**
     * Obtener roles para select/dropdown
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getForSelect()
    {
        return static::orderBy('name')
            ->get()
            ->map(function ($role) {
                return [
                    'id' => $role->id,
                    'name' => $role->name,
                    'description' => $role->description,
                    'users_count' => $role->getUsersCount(),
                ];
            });
    }

    /**
     * Buscar rol por nombre
     *
     * @param string $name
     * @return Role|null
     */
    public static function findByName($name)
    {
        return static::whereName($name)->first();
    }

    /**
     * Crear o actualizar rol
     *
     * @param string $name
     * @param string|null $description
     * @param array $permissions
     * @return Role
     */
    public static function createOrUpdate($name, $description = null, array $permissions = [])
    {
        $role = static::firstOrCreate(
            ['name' => $name],
            ['description' => $description]
        );

        if (!empty($permissions)) {
            $role->syncPermissions($permissions);
        }

        return $role;
    }
}
