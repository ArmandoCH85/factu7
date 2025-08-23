<?php

namespace App\Http\Requests\Tenant;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Class RoleRequest
 * 
 * Validación para roles del sistema
 * 
 * @package App\Http\Requests\Tenant
 */
class RoleRequest extends FormRequest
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
        $roleId = $this->route('id'); // Para actualizaciones

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'min:2',
                Rule::unique('roles', 'name')->ignore($roleId),
                function ($attribute, $value, $fail) {
                    // Validar que no se use un nombre reservado del sistema
                    $reservedNames = ['system', 'root', 'admin', 'administrator'];
                    if (in_array(strtolower(trim($value)), $reservedNames) && !$this->isSystemRole($roleId)) {
                        $fail('El nombre del rol no puede usar nombres reservados del sistema.');
                    }
                },
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'permissions' => [
                'nullable',
                'array',
            ],
            'permissions.*' => [
                'required_with:permissions',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    // Validar formato del permiso (modulo.accion)
                    if (!preg_match('/^[a-z_]+\.[a-z_]+$/', $value)) {
                        $fail('El formato del permiso debe ser: modulo.accion (ej: documents.create)');
                    }
                },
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
            'name.required' => 'El nombre del rol es obligatorio.',
            'name.string' => 'El nombre del rol debe ser una cadena de texto.',
            'name.max' => 'El nombre del rol no puede exceder los 255 caracteres.',
            'name.min' => 'El nombre del rol debe tener al menos 2 caracteres.',
            'name.unique' => 'Ya existe un rol con este nombre.',
            
            'description.string' => 'La descripción debe ser una cadena de texto.',
            'description.max' => 'La descripción no puede exceder los 1000 caracteres.',
            
            'permissions.array' => 'Los permisos deben ser un arreglo.',
            'permissions.*.required_with' => 'Cada permiso es obligatorio cuando se especifican permisos.',
            'permissions.*.string' => 'Cada permiso debe ser una cadena de texto.',
            'permissions.*.max' => 'Cada permiso no puede exceder los 255 caracteres.',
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
            'name' => 'nombre del rol',
            'description' => 'descripción',
            'permissions' => 'permisos',
            'permissions.*' => 'permiso',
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

        // Limpiar descripción
        if ($this->has('description')) {
            $this->merge([
                'description' => trim($this->description) ?: null,
            ]);
        }

        // Limpiar y validar permisos
        if ($this->has('permissions') && is_array($this->permissions)) {
            $cleanPermissions = array_filter(
                array_map('trim', $this->permissions),
                function ($permission) {
                    return !empty($permission);
                }
            );
            
            $this->merge([
                'permissions' => array_unique($cleanPermissions),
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
            $validator->errors()->add('name', 'El nombre del rol no puede contener caracteres especiales como <, >, ", \'');
        }

        // Validar longitud mínima significativa
        if ($this->name && strlen(trim($this->name)) < 2) {
            $validator->errors()->add('name', 'El nombre del rol debe tener al menos 2 caracteres significativos.');
        }

        // Validar permisos válidos
        $this->validatePermissions($validator);

        // Validar que no se eliminen permisos críticos de roles importantes
        $this->validateCriticalPermissions($validator);
    }

    /**
     * Validar que los permisos sean válidos
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    protected function validatePermissions($validator)
    {
        if (!$this->permissions || !is_array($this->permissions)) {
            return;
        }

        // Lista de módulos válidos
        $validModules = [
            'documents', 'items', 'customers', 'users', 'reports', 
            'inventory', 'purchases', 'settings', 'sales', 'finance'
        ];

        // Lista de acciones válidas
        $validActions = [
            'create', 'read', 'update', 'delete', 'send', 'export', 
            'import', 'approve', 'reject', 'cancel'
        ];

        foreach ($this->permissions as $index => $permission) {
            if (strpos($permission, '.') === false) {
                $validator->errors()->add("permissions.{$index}", 'El permiso debe tener el formato: modulo.accion');
                continue;
            }

            [$module, $action] = explode('.', $permission, 2);

            if (!in_array($module, $validModules)) {
                $validator->errors()->add("permissions.{$index}", "El módulo '{$module}' no es válido.");
            }

            if (!in_array($action, $validActions)) {
                $validator->errors()->add("permissions.{$index}", "La acción '{$action}' no es válida.");
            }
        }
    }

    /**
     * Validar permisos críticos para roles importantes
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    protected function validateCriticalPermissions($validator)
    {
        $roleId = $this->route('id');
        
        if (!$roleId) {
            return; // Solo validar en actualizaciones
        }

        $role = \App\Models\Tenant\Role::find($roleId);
        
        if (!$role) {
            return;
        }

        // Si es un rol de administrador y tiene usuarios asignados
        if (stripos($role->name, 'admin') !== false && $role->hasUsers()) {
            $currentPermissions = $role->getPermissionSlugs();
            $newPermissions = $this->permissions ?? [];
            
            $criticalPermissions = ['users.read', 'users.update', 'settings.read'];
            $removedCritical = array_intersect($criticalPermissions, array_diff($currentPermissions, $newPermissions));
            
            if (!empty($removedCritical)) {
                $validator->errors()->add('permissions', 'No se pueden eliminar permisos críticos de un rol de administrador que tiene usuarios asignados.');
            }
        }
    }

    /**
     * Verificar si es un rol del sistema
     *
     * @param int|null $roleId
     * @return bool
     */
    protected function isSystemRole($roleId)
    {
        if (!$roleId) {
            return false;
        }

        $role = \App\Models\Tenant\Role::find($roleId);
        return $role && in_array($role->id, [1, 2]); // IDs de roles del sistema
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
