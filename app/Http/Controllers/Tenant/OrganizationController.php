<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\AreaRequest;
use App\Http\Requests\Tenant\JobPositionRequest;
use App\Models\Tenant\Area;
use App\Models\Tenant\JobPosition;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Exception;

/**
 * Class OrganizationController
 * 
 * Controlador para gestionar la estructura organizacional (áreas y puestos de trabajo)
 * 
 * @package App\Http\Controllers\Tenant
 */
class OrganizationController extends Controller
{
    /**
     * Constructor del controlador
     */
    public function __construct()
    {
        $this->middleware('auth');
        // Comentamos temporalmente los middlewares de permisos para debugging
        // $this->middleware('permission:organization.read')->only(['index']);
        // $this->middleware('permission:organization.create')->only(['storeArea', 'storeJobPosition']);
        // $this->middleware('permission:organization.update')->only(['storeArea', 'storeJobPosition']);
        // $this->middleware('permission:organization.delete')->only(['destroyArea', 'destroyJobPosition']);
    }

    /**
     * Mostrar la vista principal de organización
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('tenant.organization.index');
    }

    /**
     * Obtener un área específica
     *
     * @param int $id
     * @return JsonResponse
     */
    public function showArea($id): JsonResponse
    {
        try {
            $area = Area::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $area
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Área no encontrada'
            ], 404);
        }
    }

    /**
     * Obtener todas las áreas con estructura jerárquica
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getAreas(Request $request): JsonResponse
    {
        try {
            // Verificar si la tabla existe
            if (!Schema::hasTable('areas')) {
                return response()->json([
                    'success' => false,
                    'message' => 'La tabla de áreas no existe. Ejecute las migraciones primero.'
                ], 500);
            }

            $areas = Area::orderBy('name')->get();

            // Transformar datos para respuesta de forma simple
            $areasData = $areas->map(function ($area) {
                return [
                    'id' => $area->id,
                    'name' => $area->name,
                    'parent_id' => $area->parent_id,
                    'parent_name' => $area->parent_id ?
                        optional(Area::find($area->parent_id))->name : null,
                    'description' => $area->description ?? '',
                    'active' => $area->status ?? true,
                    'level' => $area->parent_id ? 1 : 0,
                    'job_positions_count' => 0, // Simplificado por ahora
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $areasData,
                'message' => 'Áreas obtenidas exitosamente'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las áreas: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear o actualizar un área
     *
     * @param AreaRequest $request
     * @param int|null $id
     * @return JsonResponse
     */
    public function storeArea(AreaRequest $request, $id = null): JsonResponse
    {
        try {
            $data = $request->validated();

            if ($id) {
                // Actualizar área existente
                $area = Area::findOrFail($id);
                
                // Verificar que no se esté asignando como padre a sí misma o a sus hijos
                if ($data['parent_id'] && $this->wouldCreateCircularReference($area, $data['parent_id'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No se puede asignar como área padre a sí misma o a una de sus áreas hijas'
                    ], 422);
                }

                $area->update($data);
                $message = 'Área actualizada exitosamente';
            } else {
                // Crear nueva área
                $area = Area::create($data);
                $message = 'Área creada exitosamente';
            }

            // Cargar relaciones para respuesta
            $area->load(['parent', 'jobPositions']);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $area->id,
                    'name' => $area->name,
                    'parent_id' => $area->parent_id,
                    'parent_name' => $area->parent ? $area->parent->name : null,
                    'status' => $area->status,
                    'level' => $area->getLevel(),
                    'full_path' => $area->getFullPath(),
                    'job_positions_count' => $area->jobPositions->count(),
                ],
                'message' => $message
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar el área: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar un área
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroyArea($id): JsonResponse
    {
        try {
            $area = Area::findOrFail($id);

            // Verificar si tiene áreas hijas
            if ($area->hasChildren()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede eliminar un área que tiene áreas hijas. Elimine primero las áreas hijas.'
                ], 422);
            }

            // Verificar si tiene puestos de trabajo
            if ($area->jobPositions()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede eliminar un área que tiene puestos de trabajo asignados.'
                ], 422);
            }

            $areaName = $area->name;
            $area->delete();

            return response()->json([
                'success' => true,
                'message' => "Área '{$areaName}' eliminada exitosamente"
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el área: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener un puesto de trabajo específico
     *
     * @param int $id
     * @return JsonResponse
     */
    public function showJobPosition($id): JsonResponse
    {
        try {
            $jobPosition = JobPosition::with(['area'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $jobPosition
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Puesto de trabajo no encontrado'
            ], 404);
        }
    }

    /**
     * Obtener puestos de trabajo
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getJobPositions(Request $request): JsonResponse
    {
        try {
            // Verificar si la tabla existe
            if (!Schema::hasTable('job_positions')) {
                return response()->json([
                    'success' => false,
                    'message' => 'La tabla de puestos de trabajo no existe. Ejecute las migraciones primero.'
                ], 500);
            }

            $jobPositions = JobPosition::orderBy('name')->get();

            // Transformar datos para respuesta de forma simple
            $jobPositionsData = $jobPositions->map(function ($position) {
                $area = Area::find($position->area_id);
                return [
                    'id' => $position->id,
                    'name' => $position->name,
                    'area_id' => $position->area_id,
                    'area_name' => $area ? $area->name : 'Sin área',
                    'description' => $position->description ?? '',
                    'active' => $position->status ?? true,
                    'users_count' => 0, // Simplificado por ahora
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $jobPositionsData,
                'message' => 'Puestos de trabajo obtenidos exitosamente'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los puestos de trabajo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear o actualizar un puesto de trabajo
     *
     * @param JobPositionRequest $request
     * @param int|null $id
     * @return JsonResponse
     */
    public function storeJobPosition(JobPositionRequest $request, $id = null): JsonResponse
    {
        try {
            $data = $request->validated();

            if ($id) {
                // Actualizar puesto existente
                $jobPosition = JobPosition::findOrFail($id);
                $jobPosition->update($data);
                $message = 'Puesto de trabajo actualizado exitosamente';
            } else {
                // Crear nuevo puesto
                $jobPosition = JobPosition::create($data);
                $message = 'Puesto de trabajo creado exitosamente';
            }

            // Cargar relaciones para respuesta
            $jobPosition->load(['area']);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $jobPosition->id,
                    'name' => $jobPosition->name,
                    'area_id' => $jobPosition->area_id,
                    'area_name' => $jobPosition->area->name,
                    'status' => $jobPosition->status,
                    'full_name' => $jobPosition->full_name,
                    'description' => $jobPosition->description,
                    'users_count' => $jobPosition->getUsersCount(),
                ],
                'message' => $message
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar el puesto de trabajo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar un puesto de trabajo
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroyJobPosition($id): JsonResponse
    {
        try {
            $jobPosition = JobPosition::findOrFail($id);

            // Verificar si tiene usuarios asignados
            if ($jobPosition->hasUsers()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede eliminar un puesto de trabajo que tiene usuarios asignados.'
                ], 422);
            }

            $positionName = $jobPosition->name;
            $jobPosition->delete();

            return response()->json([
                'success' => true,
                'message' => "Puesto de trabajo '{$positionName}' eliminado exitosamente"
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el puesto de trabajo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener áreas para select/dropdown
     *
     * @return JsonResponse
     */
    public function getAreasForSelect(): JsonResponse
    {
        try {
            $areas = Area::getForSelect();

            return response()->json([
                'success' => true,
                'data' => $areas,
                'message' => 'Áreas para select obtenidas exitosamente'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las áreas: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener puestos de trabajo para select/dropdown
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getJobPositionsForSelect(Request $request): JsonResponse
    {
        try {
            $areaId = $request->get('area_id');
            $jobPositions = JobPosition::getForSelect($areaId);

            return response()->json([
                'success' => true,
                'data' => $jobPositions,
                'message' => 'Puestos de trabajo para select obtenidos exitosamente'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los puestos de trabajo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verificar si asignar un área padre crearía una referencia circular
     *
     * @param Area $area
     * @param int $parentId
     * @return bool
     */
    private function wouldCreateCircularReference(Area $area, $parentId): bool
    {
        if ($area->id === $parentId) {
            return true;
        }

        $children = $area->getAllChildren();
        return $children->contains('id', $parentId);
    }
}
