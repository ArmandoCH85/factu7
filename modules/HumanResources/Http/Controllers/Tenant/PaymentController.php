<?php

namespace Modules\HumanResources\Http\Controllers\Tenant;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use App\Models\Tenant\Worker;
use App\Models\Tenant\WorkerPayment;
use App\Models\Tenant\PaymentMethodType;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        // $workers = Worker::active()->orderBy('name')->get(['id', 'name']);
        return view('tenant.human_resources.payments.index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        $workers = Worker::active()->orderBy('name')->get(['id', 'name']);
        $paymentMethods = PaymentMethodType::orderBy('description')->get();
        
        return view('humanresources::tenant.payments.form', compact('workers', 'paymentMethods'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'worker_id' => 'required|exists:workers,id',
            'payment_date' => 'required|date',
            'payment_month' => 'required|string|size:2|regex:/^(0[1-9]|1[0-2])$/',
            'payment_year' => 'required|string|size:4|regex:/^[0-9]{4}$/',
            'amount' => 'required|numeric|min:0|max:999999.99',
            'payment_method_type_id' => 'required|exists:payment_method_types,id',
            'reference' => 'nullable|string|max:255',
        ]);

        $payment = WorkerPayment::create([
            'worker_id' => $request->worker_id,
            'payment_date' => $request->payment_date,
            'payment_month' => $request->payment_month,
            'payment_year' => $request->payment_year,
            'amount' => $request->amount,
            'payment_method_type_id' => $request->payment_method_type_id,
            'reference' => $request->reference,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pago registrado exitosamente',
            'data' => $payment->load(['worker', 'paymentMethodType'])
        ]);
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        $payment = WorkerPayment::with(['worker', 'paymentMethodType'])->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $payment
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $payment = WorkerPayment::findOrFail($id);
        $workers = Worker::active()->orderBy('name')->get(['id', 'name']);
        $paymentMethods = PaymentMethodType::orderBy('description')->get();
        
        return view('humanresources::tenant.payments.form', compact('payment', 'workers', 'paymentMethods'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $payment = WorkerPayment::findOrFail($id);
        
        $request->validate([
            'worker_id' => 'required|exists:workers,id',
            'payment_date' => 'required|date',
            'payment_month' => 'required|string|size:2|regex:/^(0[1-9]|1[0-2])$/',
            'payment_year' => 'required|string|size:4|regex:/^[0-9]{4}$/',
            'amount' => 'required|numeric|min:0|max:999999.99',
            'payment_method_type_id' => 'required|exists:payment_method_types,id',
            'reference' => 'nullable|string|max:255',
        ]);

        $payment->update([
            'worker_id' => $request->worker_id,
            'payment_date' => $request->payment_date,
            'payment_month' => $request->payment_month,
            'payment_year' => $request->payment_year,
            'amount' => $request->amount,
            'payment_method_type_id' => $request->payment_method_type_id,
            'reference' => $request->reference,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pago actualizado exitosamente',
            'data' => $payment->load(['worker', 'paymentMethodType'])
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        $payment = WorkerPayment::findOrFail($id);
        $payment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pago eliminado exitosamente'
        ]);
    }

    /**
     * Get payments data for DataTable
     * @param Request $request
     * @return Response
     */
    public function getPayments(Request $request)
    {
        $query = WorkerPayment::with(['worker', 'paymentMethodType']);

        // Filtros
        if ($request->worker_id) {
            $query->where('worker_id', $request->worker_id);
        }

        if ($request->payment_month) {
            $query->where('payment_month', $request->payment_month);
        }

        if ($request->payment_year) {
            $query->where('payment_year', $request->payment_year);
        }

        if ($request->from_date) {
            $query->whereDate('payment_date', '>=', $request->from_date);
        }

        if ($request->to_date) {
            $query->whereDate('payment_date', '<=', $request->to_date);
        }

        $payments = $query->orderBy('payment_date', 'desc')
            ->orderBy('worker_id')
            ->get()
            ->map(function ($payment) {
                return [
                    'id' => $payment->id,
                    'worker_name' => $payment->worker->name,
                    'payment_date' => $payment->payment_date->format('d/m/Y'),
                    'period' => $payment->period,
                    'amount' => $payment->formatted_amount,
                    'payment_method' => $payment->paymentMethodType->description,
                    'reference' => $payment->reference ?: '-',
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $payments
        ]);
    }

    /**
     * Get payment summary by worker
     * @param Request $request
     * @return Response
     */
    public function getPaymentSummary(Request $request)
    {
        $request->validate([
            'worker_id' => 'required|exists:workers,id',
            'year' => 'nullable|string|size:4|regex:/^[0-9]{4}$/',
        ]);

        $year = $request->year ?: date('Y');
        
        $payments = WorkerPayment::byWorker($request->worker_id)
            ->byYear($year)
            ->orderBy('payment_month')
            ->get();

        $summary = [
            'worker' => Worker::find($request->worker_id),
            'year' => $year,
            'total_amount' => $payments->sum('amount'),
            'payments_count' => $payments->count(),
            'monthly_payments' => $payments->groupBy('payment_month')->map(function ($monthPayments) {
                return [
                    'month_name' => $monthPayments->first()->month_name,
                    'total_amount' => $monthPayments->sum('amount'),
                    'payments_count' => $monthPayments->count(),
                    'payments' => $monthPayments->map(function ($payment) {
                        return [
                            'id' => $payment->id,
                            'payment_date' => $payment->payment_date->format('d/m/Y'),
                            'amount' => $payment->formatted_amount,
                            'payment_method' => $payment->paymentMethodType->description,
                            'reference' => $payment->reference,
                        ];
                    }),
                ];
            }),
        ];

        return response()->json([
            'success' => true,
            'data' => $summary
        ]);
    }

    /**
     * Get available months for select
     * @return Response
     */
    public function getMonths()
    {
        return response()->json([
            'success' => true,
            'data' => WorkerPayment::getMonths()
        ]);
    }

    /**
     * Get available years for select
     * @return Response
     */
    public function getYears()
    {
        $years = WorkerPayment::selectRaw('DISTINCT payment_year')
            ->orderBy('payment_year', 'desc')
            ->pluck('payment_year')
            ->toArray();

        // Agregar año actual si no existe
        $currentYear = date('Y');
        if (!in_array($currentYear, $years)) {
            array_unshift($years, $currentYear);
        }

        return response()->json([
            'success' => true,
            'data' => $years
        ]);
    }
}
