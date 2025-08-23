<?php

namespace App\Models\Tenant;

use Hyn\Tenancy\Traits\UsesTenantConnection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class JobPosition
 *
 * @package App\Models\Tenant
 * @property int $id
 * @property string $name
 * @property int $area_id
 * @property bool $status
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property-read Area $area
 * @property-read \Illuminate\Database\Eloquent\Collection|User[] $users
 * @method static Builder|JobPosition whereActive()
 * @method static Builder|JobPosition whereArea($areaId)
 */
class JobPosition extends Model
{
    use UsesTenantConnection;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'job_positions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'area_id',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'status' => 'boolean',
        'area_id' => 'integer',
    ];

    /**
     * The relationships that should always be loaded.
     *
     * @var array
     */
    protected $with = ['area'];

    /**
     * Relación con el área
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function area()
    {
        return $this->belongsTo(Area::class);
    }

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
     * Scope para obtener solo puestos activos
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopeWhereActive(Builder $query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope para filtrar por área
     *
     * @param Builder $query
     * @param int $areaId
     * @return Builder
     */
    public function scopeWhereArea(Builder $query, $areaId)
    {
        return $query->where('area_id', $areaId);
    }

    /**
     * Obtener el nombre completo del puesto (incluye área)
     *
     * @return string
     */
    public function getFullNameAttribute()
    {
        return $this->area->name . ' - ' . $this->name;
    }

    /**
     * Obtener la descripción completa del puesto
     *
     * @return string
     */
    public function getDescriptionAttribute()
    {
        return $this->name . ' (' . $this->area->getFullPath() . ')';
    }

    /**
     * Verificar si el puesto tiene usuarios asignados
     *
     * @return bool
     */
    public function hasUsers()
    {
        return $this->users()->count() > 0;
    }

    /**
     * Obtener el número de usuarios asignados
     *
     * @return int
     */
    public function getUsersCount()
    {
        return $this->users()->count();
    }

    /**
     * Obtener puestos para select/dropdown
     *
     * @param int|null $areaId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getForSelect($areaId = null)
    {
        $query = static::whereActive()
            ->with('area')
            ->orderBy('name');

        if ($areaId) {
            $query->whereArea($areaId);
        }

        return $query->get()->map(function ($position) {
            return [
                'id' => $position->id,
                'name' => $position->description,
                'area_id' => $position->area_id,
                'area_name' => $position->area->name,
            ];
        });
    }

    /**
     * Obtener puestos agrupados por área
     *
     * @return \Illuminate\Support\Collection
     */
    public static function getGroupedByArea()
    {
        return static::whereActive()
            ->with('area')
            ->get()
            ->groupBy('area.name')
            ->map(function ($positions, $areaName) {
                return [
                    'area_name' => $areaName,
                    'positions' => $positions->map(function ($position) {
                        return [
                            'id' => $position->id,
                            'name' => $position->name,
                        ];
                    }),
                ];
            });
    }
}
