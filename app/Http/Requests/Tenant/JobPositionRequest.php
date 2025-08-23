<?php

namespace App\Http\Requests\Tenant;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Class JobPositionRequest
 * 
 * Validación para puestos de trabajo
 * 
 * @package App\Http\Requests\Tenant
 */
class JobPositionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $jobPositionId = $this->route('id'); // Para actualizaciones

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'min:2',
                Rule::unique('job_positions', 'name')->ignore($jobPositionId)->where(function ($query) {
                    return $query->where('area_id', $this->area_id);
                }),
            ],
            'area_id' => [
                'required',
                'integer',
                'exists:areas,id',
                function ($attribute, $value, $fail) {
                    // Validar que el área esté activa
                    $area = \App\Models\Tenant\Area::find($value);
                    if ($area && !$area->status) {
                        $fail('No se puede asignar un puesto a un área inactiva.');
                    }
                },
            ],
            'status' => [
                'required',
                'boolean',
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required' => 'El nombre del puesto de trabajo es obligatorio.',
            'name.string' => 'El nombre del puesto de trabajo debe ser una cadena de texto.',
            'name.max' => 'El nombre del puesto de trabajo no puede exceder los 255 caracteres.',
            'name.min' => 'El nombre del puesto de trabajo debe tener al menos 2 caracteres.',
            'name.unique' => 'Ya existe un puesto de trabajo con este nombre en la misma área.',
            
            'area_id.required' => 'El área es obligatoria.',
            'area_id.integer' => 'El área debe ser un número entero válido.',
            'area_id.exists' => 'El área seleccionada no existe.',
            
            'status.required' => 'El estado del puesto de trabajo es obligatorio.',
            'status.boolean' => 'El estado del puesto de trabajo debe ser verdadero o falso.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'name' => 'nombre del puesto de trabajo',
            'area_id' => 'área',
            'status' => 'estado',
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        // Limpiar y formatear el nombre
        if ($this->has('name')) {
            $this->merge([
                'name' => trim($this->name),
            ]);
        }

        // Asegurar que area_id sea entero
        if ($this->has('area_id')) {
            $this->merge([
                'area_id' => (int) $this->area_id,
            ]);
        }

        // Asegurar que status sea boolean
        if ($this->has('status')) {
            $this->merge([
                'status' => filter_var($this->status, FILTER_VALIDATE_BOOLEAN),
            ]);
        }
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Validaciones adicionales después de las reglas básicas
            $this->validateBusinessRules($validator);
        });
    }

    /**
     * Validaciones de reglas de negocio
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    protected function validateBusinessRules($validator)
    {
        // Validar que el nombre no contenga caracteres especiales problemáticos
        if ($this->name && preg_match('/[<>"\']/', $this->name)) {
            $validator->errors()->add('name', 'El nombre del puesto no puede contener caracteres especiales como <, >, ", \'');
        }

        // Validar longitud mínima significativa
        if ($this->name && strlen(trim($this->name)) < 2) {
            $validator->errors()->add('name', 'El nombre del puesto debe tener al menos 2 caracteres significativos.');
        }

        // Validar que no se esté creando un puesto duplicado en términos de función
        $this->validateDuplicateFunction($validator);
    }

    /**
     * Validar que no se cree un puesto con función duplicada
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    protected function validateDuplicateFunction($validator)
    {
        if (!$this->name || !$this->area_id) {
            return;
        }

        $jobPositionId = $this->route('id');
        $normalizedName = strtolower(trim($this->name));

        // Lista de nombres similares que podrían considerarse duplicados
        $similarNames = [
            'jefe' => ['jefe', 'supervisor', 'coordinador', 'encargado'],
            'asistente' => ['asistente', 'auxiliar', 'ayudante'],
            'gerente' => ['gerente', 'director', 'manager'],
        ];

        foreach ($similarNames as $group) {
            if (in_array($normalizedName, $group)) {
                $existingPositions = \App\Models\Tenant\JobPosition::where('area_id', $this->area_id)
                    ->when($jobPositionId, function ($query) use ($jobPositionId) {
                        return $query->where('id', '!=', $jobPositionId);
                    })
                    ->get();

                foreach ($existingPositions as $position) {
                    $existingNormalized = strtolower(trim($position->name));
                    if (in_array($existingNormalized, $group) && $existingNormalized !== $normalizedName) {
                        $validator->errors()->add('name', "Ya existe un puesto similar ('{$position->name}') en esta área. Considere usar un nombre más específico.");
                        break 2;
                    }
                }
            }
        }
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        throw new \Illuminate\Http\Exceptions\HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}
