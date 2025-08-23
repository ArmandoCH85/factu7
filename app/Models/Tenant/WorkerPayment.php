<?php

namespace App\Models\Tenant;

use Hyn\Tenancy\Traits\UsesTenantConnection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class WorkerPayment
 *
 * @package App\Models\Tenant
 * @property int $id
 * @property int $worker_id
 * @property \Carbon\Carbon $payment_date
 * @property string $payment_month
 * @property string $payment_year
 * @property float $amount
 * @property int $payment_method_type_id
 * @property string|null $reference
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property-read Worker $worker
 * @property-read PaymentMethodType $paymentMethodType
 */
class WorkerPayment extends Model
{
    use UsesTenantConnection;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'worker_payments';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'worker_id',
        'payment_date',
        'payment_month',
        'payment_year',
        'amount',
        'payment_method_type_id',
        'reference',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'worker_id' => 'integer',
        'payment_date' => 'date',
        'amount' => 'decimal:2',
        // payment_method_type_id es char(2) en BD
        'payment_method_type_id' => 'string',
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
     * Relación con el método de pago
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function paymentMethodType()
    {
        return $this->belongsTo(PaymentMethodType::class);
    }

    /**
     * Scope para filtrar por trabajador
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $workerId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByWorker($query, $workerId)
    {
        return $query->where('worker_id', $workerId);
    }

    /**
     * Scope para filtrar por mes y año
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $month
     * @param string $year
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByPeriod($query, $month, $year)
    {
        return $query->where('payment_month', $month)->where('payment_year', $year);
    }

    /**
     * Scope para filtrar por año
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $year
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByYear($query, $year)
    {
        return $query->where('payment_year', $year);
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
        return $query->whereBetween('payment_date', [$from, $to]);
    }

    /**
     * Obtener el nombre del mes
     *
     * @return string
     */
    public function getMonthNameAttribute()
    {
        $months = [
            '01' => 'Enero',
            '02' => 'Febrero',
            '03' => 'Marzo',
            '04' => 'Abril',
            '05' => 'Mayo',
            '06' => 'Junio',
            '07' => 'Julio',
            '08' => 'Agosto',
            '09' => 'Septiembre',
            '10' => 'Octubre',
            '11' => 'Noviembre',
            '12' => 'Diciembre',
        ];

        return $months[$this->payment_month] ?? $this->payment_month;
    }

    /**
     * Obtener el período formateado
     *
     * @return string
     */
    public function getPeriodAttribute()
    {
        return $this->month_name . ' ' . $this->payment_year;
    }

    /**
     * Obtener el monto formateado
     *
     * @return string
     */
    public function getFormattedAmountAttribute()
    {
        return 'S/ ' . number_format($this->amount, 2);
    }

    /**
     * Obtener los meses disponibles
     *
     * @return array
     */
    public static function getMonths()
    {
        return [
            '01' => 'Enero',
            '02' => 'Febrero',
            '03' => 'Marzo',
            '04' => 'Abril',
            '05' => 'Mayo',
            '06' => 'Junio',
            '07' => 'Julio',
            '08' => 'Agosto',
            '09' => 'Septiembre',
            '10' => 'Octubre',
            '11' => 'Noviembre',
            '12' => 'Diciembre',
        ];
    }
}
