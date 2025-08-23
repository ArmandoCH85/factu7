<?php

namespace Modules\HumanResources\Http\Controllers\Tenant;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use App\Models\Tenant\Worker;
use App\Models\Tenant\WorkerSchedule;
use App\Models\Tenant\Establishment;
use App\Models\Tenant\CatIdentityDocumentType;

class WorkerController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        return view('tenant.human_resources.workers.index');
    }

    /**
     * Get workers data for DataTables
     */
    public function getWorkers(Request $request)
    {
        try {
            $workers = Worker::with(['identityDocumentType', 'establishment'])
                ->when($request->search['value'], function($query, $search) {
                    $query->where(function($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                          ->orWhere('number', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                    });
                })
                ->orderBy('name')
                ->get();

            $data = $workers->map(function($worker) {
                return [
                    'id' => $worker->id,
                    'name' => $worker->name . ' ' . $worker->last_name,
                    'document' => ($worker->identityDocumentType->description ?? 'N/A') . ': ' . $worker->number,
                    'telephone' => $worker->telephone ?? 'N/A',
                    'email' => $worker->email ?? 'N/A',
                    'position' => $worker->position ?? 'N/A',
                    'status' => $worker->active ? '<span class="badge badge-success">Activo</span>' : '<span class="badge badge-danger">Inactivo</span>',
                    'actions' => '
                        <button class="btn btn-sm btn-info" onclick="viewWorker('.$worker->id.')">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-warning" onclick="editWorker('.$worker->id.')">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="deleteWorker('.$worker->id.')">
                            <i class="fas fa-trash"></i>
                        </button>
                    '
                ];
            });

            return response()->json([
                'data' => $data,
                'recordsTotal' => $workers->count(),
                'recordsFiltered' => $workers->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'data' => [],
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'error' => 'Error al cargar trabajadores: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        $establishments = Establishment::orderBy('description')->get();
        $documentTypes = CatIdentityDocumentType::orderBy('description')->get();
        
        return view('humanresources::tenant.workers.form', compact('establishments', 'documentTypes'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'document_type_id' => 'required|exists:cat_identity_document_types,id',
                'document_number' => 'required|string|max:20|unique:workers,document_number',
                'position' => 'required|string|max:255',
                'establishment_id' => 'required|exists:establishments,id',
                'birth_date' => 'required|date',
                'admission_date' => 'required|date',
                'occupation' => 'required|string|max:255',
                'address' => 'nullable|string|max:500',
                'email' => 'nullable|email|max:255',
                'telephone' => 'nullable|string|max:20',
            ]);

            $worker = Worker::create([
                'name' => $request->name,
                'identity_document_type_id' => $request->document_type_id,
                'document_type_id' => $request->document_type_id,
                'document_number' => $request->document_number,
                'number' => $request->document_number,
                'position' => $request->position,
                'establishment_id' => $request->establishment_id,
                'birth_date' => $request->birth_date,
                'admission_date' => $request->admission_date,
                'occupation' => $request->occupation,
                'address' => $request->address,
                'email' => $request->email,
                'telephone' => $request->telephone,
                'active' => $request->has('active'),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Trabajador creado exitosamente',
                'data' => $worker
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor al crear el trabajador: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        $worker = Worker::with(['establishment', 'identityDocumentType', 'schedules'])->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $worker
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $worker = Worker::with('schedules')->findOrFail($id);
        $establishments = Establishment::orderBy('description')->get();
        $documentTypes = CatIdentityDocumentType::orderBy('description')->get();
        
        return view('humanresources::tenant.workers.form', compact('worker', 'establishments', 'documentTypes'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $worker = Worker::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'document_type_id' => 'required|exists:cat_identity_document_types,id',
            'document_number' => 'required|string|max:20|unique:workers,document_number,' . $id,
            'position' => 'required|string|max:255',
            'establishment_id' => 'required|exists:establishments,id',
            'birth_date' => 'required|date',
            'admission_date' => 'required|date',
            'occupation' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'email' => 'nullable|email|max:255',
            'telephone' => 'nullable|string|max:20',
            'active' => 'boolean',
        ]);

        $worker->update([
            'name' => $request->name,
            'identity_document_type_id' => $request->document_type_id,
            'document_type_id' => $request->document_type_id,
            'number' => $request->document_number,
            'document_number' => $request->document_number,
            'position' => $request->position,
            'establishment_id' => $request->establishment_id,
            'birth_date' => $request->birth_date,
            'admission_date' => $request->admission_date,
            'occupation' => $request->occupation,
            'address' => $request->address,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'active' => $request->has('active'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Trabajador actualizado exitosamente',
            'data' => $worker
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        $worker = Worker::findOrFail($id);
        $worker->delete();

        return response()->json([
            'success' => true,
            'message' => 'Trabajador eliminado exitosamente'
        ]);
    }



    /**
     * Update worker schedules
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function updateSchedules(Request $request, $id)
    {
        $worker = Worker::findOrFail($id);
        
        $request->validate([
            'schedules' => 'required|array',
            'schedules.*.day_of_week' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'schedules.*.entry_time' => 'required|date_format:H:i',
            'schedules.*.departure_time' => 'required|date_format:H:i',
            'schedules.*.lunch_entry_time' => 'nullable|date_format:H:i',
            'schedules.*.lunch_departure_time' => 'nullable|date_format:H:i',
        ]);

        // Eliminar horarios existentes
        $worker->schedules()->delete();

        // Crear nuevos horarios
        foreach ($request->schedules as $scheduleData) {
            $worker->schedules()->create($scheduleData);
        }

        return response()->json([
            'success' => true,
            'message' => 'Horarios actualizados exitosamente'
        ]);
    }

    /**
     * Get workers for select dropdown
     * @return Response
     */
    public function getWorkersForSelect()
    {
        $workers = Worker::active()
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json([
            'success' => true,
            'data' => $workers
        ]);
    }
}
