<?php

namespace Modules\Leads\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Leads\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LeadController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Lead::query();

        // Filtros
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('source')) {
            $query->bySource($request->source);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('brand_name', 'like', "%{$search}%");
            });
        }

        // Ordenamiento
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Paginación
        $leads = $query->paginate(20);

        // Para peticiones AJAX
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $leads->items(),
                'pagination' => [
                    'current_page' => $leads->currentPage(),
                    'last_page' => $leads->lastPage(),
                    'per_page' => $leads->perPage(),
                    'total' => $leads->total(),
                ]
            ]);
        }

        return view('leads::leads.index', compact('leads'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $sources = Lead::$sources;
        $statuses = Lead::$statuses;
        
        return view('leads::leads.create', compact('sources', 'statuses'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:leads,email',
            'phone' => 'nullable|string|max:20',
            'job_title' => 'nullable|string|max:255',
            'source' => 'required|string|max:255',
            'brand_name' => 'nullable|string|max:255',
            'ticket_amount' => 'nullable|numeric|min:0|max:999999.99',
            'status' => 'required|string|in:' . implode(',', array_keys(Lead::$statuses)),
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $lead = Lead::create($request->all());

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Lead creado exitosamente',
                    'data' => $lead
                ]);
            }

            return redirect()->route('leads.index')
                ->with('success', 'Lead creado exitosamente');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al crear el lead: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Error al crear el lead: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \Modules\Leads\Models\Lead  $lead
     * @return \Illuminate\Http\Response
     */
    public function show(Lead $lead)
    {
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $lead
            ]);
        }

        return view('leads::leads.show', compact('lead'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \Modules\Leads\Models\Lead  $lead
     * @return \Illuminate\Http\Response
     */
    public function edit(Lead $lead)
    {
        $sources = Lead::$sources;
        $statuses = Lead::$statuses;
        
        return view('leads::leads.edit', compact('lead', 'sources', 'statuses'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Modules\Leads\Models\Lead  $lead
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Lead $lead)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:leads,email,' . $lead->id,
            'phone' => 'nullable|string|max:20',
            'job_title' => 'nullable|string|max:255',
            'source' => 'required|string|max:255',
            'brand_name' => 'nullable|string|max:255',
            'ticket_amount' => 'nullable|numeric|min:0|max:999999.99',
            'status' => 'required|string|in:' . implode(',', array_keys(Lead::$statuses)),
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $lead->update($request->all());

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Lead actualizado exitosamente',
                    'data' => $lead
                ]);
            }

            return redirect()->route('leads.index')
                ->with('success', 'Lead actualizado exitosamente');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al actualizar el lead: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Error al actualizar el lead: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Modules\Leads\Models\Lead  $lead
     * @return \Illuminate\Http\Response
     */
    public function destroy(Lead $lead)
    {
        try {
            $lead->delete();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Lead eliminado exitosamente'
                ]);
            }

            return redirect()->route('leads.index')
                ->with('success', 'Lead eliminado exitosamente');

        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al eliminar el lead: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Error al eliminar el lead: ' . $e->getMessage());
        }
    }

    /**
     * Obtener estadísticas de leads
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function stats()
    {
        $stats = [
            'total' => Lead::count(),
            'new' => Lead::byStatus('new')->count(),
            'contacted' => Lead::byStatus('contacted')->count(),
            'qualified' => Lead::byStatus('qualified')->count(),
            'won' => Lead::byStatus('won')->count(),
            'lost' => Lead::byStatus('lost')->count(),
            'active' => Lead::active()->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}