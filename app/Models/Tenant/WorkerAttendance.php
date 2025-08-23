<?php

namespace App\Models\Tenant;

use Hyn\Tenancy\Traits\UsesTenantConnection;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

/**
 * Class WorkerAttendance
 *
 * @package App\Models\Tenant
 * @property int $id
 * @property int $worker_id
 * @property \Carbon\Carbon $date
 * @property \Carbon\Carbon|null $entry_check
 * @property \Carbon\Carbon|null $departure_check
 * @property \Carbon\Carbon|null $lunch_entry_check
 * @property \Carbon\Carbon|null $lunch_departure_check
 * @property string $status
 * @property string|null $observations
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property-read Worker $worker
 */
class WorkerAttendance extends Model
{
    use UsesTenantConnection;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'worker_attendances';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'worker_id',
        'date',
        'entry_check',
        'departure_check',
        'lunch_entry_check',
        'lunch_departure_check',
        'status',
        'observations',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'worker_id' => 'integer',
        'date' => 'date',
        'entry_check' => 'datetime',
        'departure_check' => 'datetime',
        'lunch_entry_check' => 'datetime',
        'lunch_departure_check' => 'datetime',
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
     * Scope para filtrar por fecha
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $date
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    /**
     * Scope para filtrar por rango de fechas
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $from
     * @param string $to
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByDateRange($query, $from, $to)
    {
        return $query->whereBetween('date', [$from, $to]);
    }

    /**
     * Scope para filtrar por estado
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $status
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Detectar tardanza automáticamente al guardar entry_check
     *
     * @param \Carbon\Carbon $entryCheck
     * @return void
     */
    public function detectLateness($entryCheck)
    {
        if (!$entryCheck) {
            return;
        }

        // Obtener el día de la semana en inglés
        $dayOfWeek = strtolower($this->date->format('l'));

        // Buscar el horario del trabajador para este día
        $schedule = $this->worker->schedules()->byDay($dayOfWeek)->first();

        if (!$schedule) {
            // Si no hay horario definido, marcar como ausente
            $this->status = 'Ausente';
            return;
        }

        // Comparar hora de entrada
        $scheduledEntry = Carbon::createFromFormat('H:i:s', $schedule->entry_time);
        $actualEntry = Carbon::createFromFormat('H:i:s', $entryCheck->format('H:i:s'));

        if ($actualEntry->gt($scheduledEntry)) {
            $this->status = 'Tardanza';
        } else {
            $this->status = 'Puntual';
        }
    }

    /**
     * Obtener los estados disponibles
     *
     * @return array
     */
    public static function getStatuses()
    {
        return [
            'Puntual' => 'Puntual',
            'Tardanza' => 'Tardanza',
            'Ausente' => 'Ausente',
        ];
    }

    /**
     * Obtener el color del badge según el estado
     *
     * @return string
     */
    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            'Puntual' => 'badge-success',
            'Tardanza' => 'badge-warning',
            'Ausente' => 'badge-danger',
        ];

        return $classes[$this->status] ?? 'badge-secondary';
    }
}
