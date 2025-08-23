<?php

namespace App\Models\Tenant;

use Hyn\Tenancy\Traits\UsesTenantConnection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Worker
 *
 * @package App\Models\Tenant
 * @property int $id
 * @property string $identity_document_type_id
 * @property string $number
 * @property string $name
 * @property \Carbon\Carbon $birth_date
 * @property \Carbon\Carbon $admission_date
 * @property string $occupation
 * @property string|null $address
 * @property string|null $email
 * @property string|null $telephone
 * @property int|null $document_type_id
 * @property string|null $document_number
 * @property string|null $position
 * @property int|null $establishment_id
 * @property bool $active
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property-read \App\Models\Tenant\Establishment|null $establishment
 * @property-read \App\Models\Tenant\CatIdentityDocumentType $identityDocumentType
 * @property-read \Illuminate\Database\Eloquent\Collection|WorkerSchedule[] $schedules
 * @property-read \Illuminate\Database\Eloquent\Collection|WorkerAttendance[] $attendances
 * @property-read \Illuminate\Database\Eloquent\Collection|WorkerPayment[] $payments
 */
class Worker extends Model
{
    use UsesTenantConnection;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'workers';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'identity_document_type_id',
        'number',
        'name',
        'birth_date',
        'admission_date',
        'occupation',
        'address',
        'email',
        'telephone',
        'document_type_id',
        'document_number',
        'position',
        'establishment_id',
        'active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'birth_date' => 'date',
        'admission_date' => 'date',
        'active' => 'boolean',
        'document_type_id' => 'integer',
        'establishment_id' => 'integer',
    ];

    /**
     * Relación con el establecimiento
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function establishment()
    {
        return $this->belongsTo(Establishment::class);
    }

    /**
     * Relación con el tipo de documento de identidad
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function identityDocumentType()
    {
        return $this->belongsTo(CatIdentityDocumentType::class, 'identity_document_type_id');
    }

    /**
     * Relación con los horarios del trabajador
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function schedules()
    {
        return $this->hasMany(WorkerSchedule::class);
    }

    /**
     * Relación con las asistencias del trabajador
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function attendances()
    {
        return $this->hasMany(WorkerAttendance::class);
    }

    /**
     * Relación con los pagos del trabajador
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments()
    {
        return $this->hasMany(WorkerPayment::class);
    }

    /**
     * Scope para obtener solo trabajadores activos
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope para filtrar por establecimiento
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $establishmentId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByEstablishment($query, $establishmentId)
    {
        return $query->where('establishment_id', $establishmentId);
    }

    /**
     * Obtener el nombre completo del trabajador
     *
     * @return string
     */
    public function getFullNameAttribute()
    {
        return $this->name;
    }

    /**
     * Obtener el nombre del establecimiento
     *
     * @return string
     */
    public function getEstablishmentNameAttribute()
    {
        return $this->establishment ? $this->establishment->description : '-';
    }
}
