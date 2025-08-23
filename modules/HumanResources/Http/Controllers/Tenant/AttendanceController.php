<?php

namespace Modules\HumanResources\Http\Controllers\Tenant;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use App\Models\Tenant\Worker;
use App\Models\Tenant\WorkerAttendance;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        // $workers = Worker::active()->orderBy('name')->get(['id', 'name']);
        return view('tenant.human_resources.attendances.index');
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
            'date' => 'required|date',
            'entry_check' => 'nullable|date_format:Y-m-d H:i:s',
            'departure_check' => 'nullable|date_format:Y-m-d H:i:s',
            'lunch_entry_check' => 'nullable|date_format:Y-m-d H:i:s',
            'lunch_departure_check' => 'nullable|date_format:Y-m-d H:i:s',
            'observations' => 'nullable|string|max:1000',
        ]);

        // Verificar si ya existe un registro para este trabajador y fecha
        $existingAttendance = WorkerAttendance::where('worker_id', $request->worker_id)
            ->whereDate('date', $request->date)
            ->first();

        if ($existingAttendance) {
            return response()->json([
                'success' => false,
                'message' => 'Ya existe un registro de asistencia para este trabajador en la fecha seleccionada'
            ], 422);
        }

        $attendance = new WorkerAttendance([
            'worker_id' => $request->worker_id,
            'date' => $request->date,
            'entry_check' => $request->entry_check,
            'departure_check' => $request->departure_check,
            'lunch_entry_check' => $request->lunch_entry_check,
            'lunch_departure_check' => $request->lunch_departure_check,
            'observations' => $request->observations,
        ]);

        // Detectar tardanza automáticamente si hay entry_check
        if ($request->entry_check) {
            $attendance->detectLateness(Carbon::parse($request->entry_check));
        }

        $attendance->save();

        return response()->json([
            'success' => true,
            'message' => 'Asistencia registrada exitosamente',
            'data' => $attendance->load('worker')
        ]);
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        $attendance = WorkerAttendance::with('worker')->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $attendance
        ]);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $attendance = WorkerAttendance::findOrFail($id);
        
        $request->validate([
            'entry_check' => 'nullable|date_format:Y-m-d H:i:s',
            'departure_check' => 'nullable|date_format:Y-m-d H:i:s',
            'lunch_entry_check' => 'nullable|date_format:Y-m-d H:i:s',
            'lunch_departure_check' => 'nullable|date_format:Y-m-d H:i:s',
            'observations' => 'nullable|string|max:1000',
        ]);

        $attendance->fill([
            'entry_check' => $request->entry_check,
            'departure_check' => $request->departure_check,
            'lunch_entry_check' => $request->lunch_entry_check,
            'lunch_departure_check' => $request->lunch_departure_check,
            'observations' => $request->observations,
        ]);

        // Re-detectar tardanza si se actualiza entry_check
        if ($request->entry_check) {
            $attendance->detectLateness(Carbon::parse($request->entry_check));
        }

        $attendance->save();

        return response()->json([
            'success' => true,
            'message' => 'Asistencia actualizada exitosamente',
            'data' => $attendance->load('worker')
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        $attendance = WorkerAttendance::findOrFail($id);
        $attendance->delete();

        return response()->json([
            'success' => true,
            'message' => 'Registro de asistencia eliminado exitosamente'
        ]);
    }

    /**
     * Get attendances data for DataTable
     * @param Request $request
     * @return Response
     */
    public function getAttendances(Request $request)
    {
        $query = WorkerAttendance::with('worker');

        // Filtros
        if ($request->worker_id) {
            $query->where('worker_id', $request->worker_id);
        }

        if ($request->from_date) {
            $query->whereDate('date', '>=', $request->from_date);
        }

        if ($request->to_date) {
            $query->whereDate('date', '<=', $request->to_date);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $attendances = $query->orderBy('date', 'desc')
            ->orderBy('worker_id')
            ->get()
            ->map(function ($attendance) {
                return [
                    'id' => $attendance->id,
                    'worker_name' => $attendance->worker->name,
                    'date' => $attendance->date->format('d/m/Y'),
                    'entry_check' => $attendance->entry_check ? $attendance->entry_check->format('H:i') : '-',
                    'departure_check' => $attendance->departure_check ? $attendance->departure_check->format('H:i') : '-',
                    'lunch_entry_check' => $attendance->lunch_entry_check ? $attendance->lunch_entry_check->format('H:i') : '-',
                    'lunch_departure_check' => $attendance->lunch_departure_check ? $attendance->lunch_departure_check->format('H:i') : '-',
                    'status' => $attendance->status,
                    'status_badge_class' => $attendance->status_badge_class,
                    'observations' => $attendance->observations,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $attendances
        ]);
    }

    /**
     * Register quick entry check
     * @param Request $request
     * @return Response
     */
    public function quickEntry(Request $request)
    {
        $request->validate([
            'worker_id' => 'required|exists:workers,id',
        ]);

        $today = Carbon::today();
        $now = Carbon::now();

        // Buscar o crear registro de asistencia para hoy
        $attendance = WorkerAttendance::firstOrCreate(
            [
                'worker_id' => $request->worker_id,
                'date' => $today,
            ],
            [
                'entry_check' => $now,
                'status' => 'Ausente', // Se actualizará automáticamente
            ]
        );

        // Si ya existe y no tiene entry_check, actualizar
        if (!$attendance->entry_check) {
            $attendance->entry_check = $now;
            $attendance->detectLateness($now);
            $attendance->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Entrada registrada exitosamente',
            'data' => $attendance->load('worker')
        ]);
    }

    /**
     * Register quick departure check
     * @param Request $request
     * @return Response
     */
    public function quickDeparture(Request $request)
    {
        $request->validate([
            'worker_id' => 'required|exists:workers,id',
        ]);

        $today = Carbon::today();
        $now = Carbon::now();

        $attendance = WorkerAttendance::where('worker_id', $request->worker_id)
            ->whereDate('date', $today)
            ->first();

        if (!$attendance) {
            return response()->json([
                'success' => false,
                'message' => 'No se encontró registro de entrada para hoy'
            ], 422);
        }

        $attendance->departure_check = $now;
        $attendance->save();

        return response()->json([
            'success' => true,
            'message' => 'Salida registrada exitosamente',
            'data' => $attendance->load('worker')
        ]);
    }
}
