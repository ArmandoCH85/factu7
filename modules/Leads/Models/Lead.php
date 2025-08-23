<?php

namespace Modules\Leads\Models;

use Hyn\Tenancy\Traits\UsesTenantConnection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Lead
 *
 * @package Modules\Leads\Models
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $phone
 * @property string|null $job_title
 * @property string $source
 * @property string|null $brand_name
 * @property float|null $ticket_amount
 * @property string $status
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Lead extends Model
{
    use UsesTenantConnection;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'leads';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'job_title',
        'source',
        'brand_name',
        'ticket_amount',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'ticket_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Opciones válidas para el campo source
     *
     * @var array
     */
    public static $sources = [
        'Meta' => 'Meta',
        'Facebook' => 'Facebook',
        'Instagram' => 'Instagram',
        'Google' => 'Google',
        'Orgánico' => 'Orgánico',
        'Recomendación' => 'Recomendación',
        'Email Marketing' => 'Email Marketing',
        'Llamada Fría' => 'Llamada Fría',
        'Evento' => 'Evento',
        'Otro' => 'Otro',
    ];

    /**
     * Opciones válidas para el campo status
     *
     * @var array
     */
    public static $statuses = [
        'new' => 'Nuevo',
        'contacted' => 'Contactado',
        'qualified' => 'Calificado',
        'proposal' => 'Propuesta Enviada',
        'negotiation' => 'En Negociación',
        'won' => 'Ganado',
        'lost' => 'Perdido',
    ];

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
     * Scope para filtrar por fuente
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $source
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeBySource($query, $source)
    {
        return $query->where('source', $source);
    }

    /**
     * Scope para leads activos (no perdidos)
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', '!=', 'lost');
    }

    /**
     * Obtener el nombre del estado en español
     *
     * @return string
     */
    public function getStatusNameAttribute()
    {
        return self::$statuses[$this->status] ?? $this->status;
    }

    /**
     * Obtener el color del estado para la interfaz
     *
     * @return string
     */
    public function getStatusColorAttribute()
    {
        $colors = [
            'new' => 'primary',
            'contacted' => 'info',
            'qualified' => 'warning',
            'proposal' => 'secondary',
            'negotiation' => 'dark',
            'won' => 'success',
            'lost' => 'danger',
        ];

        return $colors[$this->status] ?? 'secondary';
    }

    /**
     * Formatear el monto del ticket
     *
     * @return string
     */
    public function getFormattedTicketAmountAttribute()
    {
        if ($this->ticket_amount) {
            return 'S/ ' . number_format($this->ticket_amount, 2);
        }
        return '-';
    }

    /**
     * Validar si el lead puede ser editado
     *
     * @return bool
     */
    public function canBeEdited()
    {
        return !in_array($this->status, ['won', 'lost']);
    }

    /**
     * Marcar como ganado
     *
     * @return bool
     */
    public function markAsWon()
    {
        $this->status = 'won';
        return $this->save();
    }

    /**
     * Marcar como perdido
     *
     * @return bool
     */
    public function markAsLost()
    {
        $this->status = 'lost';
        return $this->save();
    }
}