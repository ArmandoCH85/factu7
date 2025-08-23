<?php

namespace App\Models\Tenant;

use Hyn\Tenancy\Traits\UsesTenantConnection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class WorkerSchedule
 *
 * @package App\Models\Tenant
 * @property int $id
 * @property int $worker_id
 * @property string $day_of_week
 * @property string $entry_time
 * @property string $departure_time
 * @property string|null $lunch_entry_time
 * @property string|null $lunch_departure_time
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property-read Worker $worker
 */
class WorkerSchedule extends Model
{
    use UsesTenantConnection;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'worker_schedules';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'worker_id',
        'day_of_week',
        'entry_time',
        'departure_time',
        'lunch_entry_time',
        'lunch_departure_time',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'worker_id' => 'integer',
    ];

    /**
     * Relación con el trabajador
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }

    /**
     * Obtener el nombre del día en español
     *
     * @return string
     */
    public function getDayNameAttribute()
    {
        $days = [
            'monday' => 'Lunes',
            'tuesday' => 'Martes',
            'wednesday' => 'Miércoles',
            'thursday' => 'Jueves',
            'friday' => 'Viernes',
            'saturday' => 'Sábado',
            'sunday' => 'Domingo',
        ];

        return $days[$this->day_of_week] ?? $this->day_of_week;
    }

    /**
     * Scope para filtrar por día de la semana
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $day
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByDay($query, $day)
    {
        return $query->where('day_of_week', $day);
    }

    /**
     * Obtener los días de la semana disponibles
     *
     * @return array
     */
    public static function getDaysOfWeek()
    {
        return [
            'monday' => 'Lunes',
            'tuesday' => 'Martes',
            'wednesday' => 'Miércoles',
            'thursday' => 'Jueves',
            'friday' => 'Viernes',
            'saturday' => 'Sábado',
            'sunday' => 'Domingo',
        ];
    }
}
