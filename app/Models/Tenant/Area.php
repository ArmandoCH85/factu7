<?php

namespace App\Models\Tenant;

use Hyn\Tenancy\Traits\UsesTenantConnection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class Area
 *
 * @package App\Models\Tenant
 * @property int $id
 * @property string $name
 * @property int|null $parent_id
 * @property bool $status
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property-read Area|null $parent
 * @property-read \Illuminate\Database\Eloquent\Collection|Area[] $children
 * @property-read \Illuminate\Database\Eloquent\Collection|JobPosition[] $jobPositions
 * @method static Builder|Area whereActive()
 * @method static Builder|Area whereParent($parentId = null)
 */
class Area extends Model
{
    use UsesTenantConnection;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'areas';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'parent_id',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'status' => 'boolean',
        'parent_id' => 'integer',
    ];

    /**
     * Relación con el área padre
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function parent()
    {
        return $this->belongsTo(Area::class, 'parent_id');
    }

    /**
     * Relación con las áreas hijas
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function children()
    {
        return $this->hasMany(Area::class, 'parent_id');
    }

    /**
     * Relación con los puestos de trabajo
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function jobPositions()
    {
        return $this->hasMany(JobPosition::class);
    }

    /**
     * Scope para obtener solo áreas activas
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopeWhereActive(Builder $query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope para filtrar por área padre
     *
     * @param Builder $query
     * @param int|null $parentId
     * @return Builder
     */
    public function scopeWhereParent(Builder $query, $parentId = null)
    {
        return $query->where('parent_id', $parentId);
    }

    /**
     * Obtener todas las áreas hijas recursivamente
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllChildren()
    {
        $children = collect();
        
        foreach ($this->children as $child) {
            $children->push($child);
            $children = $children->merge($child->getAllChildren());
        }
        
        return $children;
    }

    /**
     * Verificar si es área raíz (sin padre)
     *
     * @return bool
     */
    public function isRoot()
    {
        return is_null($this->parent_id);
    }

    /**
     * Verificar si tiene áreas hijas
     *
     * @return bool
     */
    public function hasChildren()
    {
        return $this->children()->count() > 0;
    }

    /**
     * Obtener el nivel jerárquico del área
     *
     * @return int
     */
    public function getLevel()
    {
        $level = 0;
        $parent = $this->parent;
        
        while ($parent) {
            $level++;
            $parent = $parent->parent;
        }
        
        return $level;
    }

    /**
     * Obtener la ruta completa del área (breadcrumb)
     *
     * @param string $separator
     * @return string
     */
    public function getFullPath($separator = ' > ')
    {
        $path = [$this->name];
        $parent = $this->parent;
        
        while ($parent) {
            array_unshift($path, $parent->name);
            $parent = $parent->parent;
        }
        
        return implode($separator, $path);
    }

    /**
     * Obtener áreas para select/dropdown
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getForSelect()
    {
        return static::whereActive()
            ->orderBy('name')
            ->get()
            ->map(function ($area) {
                return [
                    'id' => $area->id,
                    'name' => $area->getFullPath(),
                    'level' => $area->getLevel(),
                ];
            });
    }
}
