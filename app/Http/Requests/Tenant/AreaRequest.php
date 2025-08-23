<?php

namespace App\Http\Requests\Tenant;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Class AreaRequest
 * 
 * Validación para áreas organizacionales
 * 
 * @package App\Http\Requests\Tenant
 */
class AreaRequest extends FormRequest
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
        $areaId = $this->route('id'); // Para actualizaciones

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'min:2',
                Rule::unique('areas', 'name')->ignore($areaId)->where(function ($query) {
                    return $query->where('parent_id', $this->parent_id);
                }),
            ],
            'parent_id' => [
                'nullable',
                'integer',
                'exists:areas,id',
                function ($attribute, $value, $fail) use ($areaId) {
                    // Validar que no se asigne como padre a sí misma
                    if ($areaId && $value == $areaId) {
                        $fail('Un área no puede ser padre de sí misma.');
                    }
                    
                    // Validar que no se cree una referencia circular
                    if ($areaId && $value && $this->wouldCreateCircularReference($areaId, $value)) {
                        $fail('No se puede asignar como área padre a una de sus áreas hijas.');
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
            'name.required' => 'El nombre del área es obligatorio.',
            'name.string' => 'El nombre del área debe ser una cadena de texto.',
            'name.max' => 'El nombre del área no puede exceder los 255 caracteres.',
            'name.min' => 'El nombre del área debe tener al menos 2 caracteres.',
            'name.unique' => 'Ya existe un área con este nombre en el mismo nivel jerárquico.',
            
            'parent_id.integer' => 'El área padre debe ser un número entero válido.',
            'parent_id.exists' => 'El área padre seleccionada no existe.',
            
            'status.required' => 'El estado del área es obligatorio.',
            'status.boolean' => 'El estado del área debe ser verdadero o falso.',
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
            'name' => 'nombre del área',
            'parent_id' => 'área padre',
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

        // Convertir parent_id vacío a null
        if ($this->has('parent_id') && empty($this->parent_id)) {
            $this->merge([
                'parent_id' => null,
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
            $validator->errors()->add('name', 'El nombre del área no puede contener caracteres especiales como <, >, ", \'');
        }

        // Validar longitud mínima significativa
        if ($this->name && strlen(trim($this->name)) < 2) {
            $validator->errors()->add('name', 'El nombre del área debe tener al menos 2 caracteres significativos.');
        }
    }

    /**
     * Verificar si asignar un área padre crearía una referencia circular
     *
     * @param int $areaId
     * @param int $parentId
     * @return bool
     */
    private function wouldCreateCircularReference($areaId, $parentId)
    {
        if (!$areaId || !$parentId) {
            return false;
        }

        // Obtener todos los hijos del área actual
        $area = \App\Models\Tenant\Area::find($areaId);
        if (!$area) {
            return false;
        }

        $children = $area->getAllChildren();
        return $children->contains('id', $parentId);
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
