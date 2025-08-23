# Documentación: Controladores y Lógica de Backend - Sistema de Organigrama

## Resumen

Se han implementado los controladores y validaciones necesarios para gestionar el sistema de organigrama, incluyendo áreas, puestos de trabajo y roles con sus respectivos permisos.

## Controladores Implementados

### 1. **OrganizationController**
**Ubicación**: `app/Http/Controllers/Tenant/OrganizationController.php`

#### **Responsabilidades**
- Gestión completa de áreas organizacionales
- Administración de puestos de trabajo
- Validación de jerarquías y referencias circulares
- Endpoints para selects/dropdowns

#### **Métodos Principales**

##### **Gestión de Áreas**
```php
// Obtener áreas con estructura jerárquica
GET /organization/areas
// Parámetros: status, parent_id, hierarchical

// Crear nueva área
POST /organization/areas
// Body: {name, parent_id, status}

// Actualizar área existente
PUT /organization/areas/{id}
// Body: {name, parent_id, status}

// Eliminar área
DELETE /organization/areas/{id}

// Obtener áreas para select
GET /organization/areas/for-select
```

##### **Gestión de Puestos de Trabajo**
```php
// Obtener puestos de trabajo
GET /organization/job-positions
// Parámetros: area_id, status

// Crear nuevo puesto
POST /organization/job-positions
// Body: {name, area_id, status}

// Actualizar puesto existente
PUT /organization/job-positions/{id}
// Body: {name, area_id, status}

// Eliminar puesto
DELETE /organization/job-positions/{id}

// Obtener puestos para select
GET /organization/job-positions/for-select
// Parámetros: area_id (opcional)
```

#### **Validaciones de Negocio**
- **Referencias Circulares**: Previene que un área sea padre de sí misma o de sus hijos
- **Dependencias**: No permite eliminar áreas con hijos o puestos asignados
- **Integridad**: Verifica que los puestos no tengan usuarios antes de eliminar

### 2. **RoleController**
**Ubicación**: `app/Http/Controllers/Tenant/RoleController.php`

#### **Responsabilidades**
- Gestión completa de roles del sistema
- Administración de permisos granulares
- Estadísticas y reportes de roles
- Validación de permisos críticos

#### **Métodos Principales**

##### **CRUD de Roles**
```php
// Listar todos los roles
GET /roles
// Parámetros: search (opcional)

// Obtener rol específico
GET /roles/{id}

// Crear nuevo rol
POST /roles
// Body: {name, description, permissions[]}

// Actualizar rol existente
PUT /roles/{id}
// Body: {name, description, permissions[]}

// Eliminar rol
DELETE /roles/{id}
```

##### **Gestión de Permisos**
```php
// Obtener permisos disponibles
GET /roles/permissions/available

// Asignar permisos a rol
POST /roles/{id}/permissions
// Body: {permissions[]}

// Obtener roles para select
GET /roles/for-select/list

// Estadísticas de roles
GET /roles/statistics/summary
```

#### **Características Avanzadas**
- **Permisos Agrupados**: Los permisos se agrupan por módulo para mejor organización
- **Validación de Permisos Críticos**: Previene eliminar permisos esenciales de roles importantes
- **Estadísticas**: Proporciona métricas sobre uso de roles y permisos

### 3. **UserController (Actualizado)**
**Ubicación**: `app/Http/Controllers/Tenant/UserController.php`

#### **Nuevas Funcionalidades Agregadas**

##### **Datos Organizacionales**
```php
// Obtener puestos por área
GET /users/job-positions-by-area
// Parámetros: area_id

// Información organizacional del usuario
GET /users/{user}/organizational-info

// Verificar permisos del usuario
POST /users/{user}/check-permissions
// Body: {permissions[]}
```

##### **Integración con Organigrama**
- Los métodos `store()` y `update()` ahora soportan `job_position_id` y `role_id`
- El método `tables()` incluye áreas, puestos y roles para formularios
- Nuevos métodos para obtener información organizacional

## Clases de Validación (FormRequest)

### 1. **AreaRequest**
**Ubicación**: `app/Http/Requests/Tenant/AreaRequest.php`

#### **Reglas de Validación**
```php
'name' => 'required|string|max:255|min:2|unique:areas,name'
'parent_id' => 'nullable|integer|exists:areas,id'
'status' => 'required|boolean'
```

#### **Validaciones Especiales**
- **Unicidad por Nivel**: El nombre debe ser único dentro del mismo nivel jerárquico
- **Referencias Circulares**: Previene asignar como padre a un área hija
- **Caracteres Especiales**: No permite caracteres problemáticos en el nombre
- **Auto-referencia**: Previene que un área sea padre de sí misma

### 2. **JobPositionRequest**
**Ubicación**: `app/Http/Requests/Tenant/JobPositionRequest.php`

#### **Reglas de Validación**
```php
'name' => 'required|string|max:255|min:2|unique:job_positions,name'
'area_id' => 'required|integer|exists:areas,id'
'status' => 'required|boolean'
```

#### **Validaciones Especiales**
- **Unicidad por Área**: El nombre debe ser único dentro de la misma área
- **Área Activa**: Solo permite asignar puestos a áreas activas
- **Funciones Similares**: Detecta y advierte sobre puestos con funciones similares
- **Caracteres Especiales**: Validación de formato del nombre

### 3. **RoleRequest**
**Ubicación**: `app/Http/Requests/Tenant/RoleRequest.php`

#### **Reglas de Validación**
```php
'name' => 'required|string|max:255|min:2|unique:roles,name'
'description' => 'nullable|string|max:1000'
'permissions' => 'nullable|array'
'permissions.*' => 'required_with:permissions|string|max:255'
```

#### **Validaciones Especiales**
- **Nombres Reservados**: Previene usar nombres del sistema como 'admin', 'root'
- **Formato de Permisos**: Valida formato `modulo.accion` (ej: `documents.create`)
- **Módulos Válidos**: Verifica que los módulos existan en el sistema
- **Permisos Críticos**: Protege permisos esenciales en roles importantes

### 4. **UserRequest (Actualizado)**
**Ubicación**: `app/Http/Requests/Tenant/UserRequest.php`

#### **Nuevos Campos Agregados**
```php
'job_position_id' => 'nullable|integer|exists:job_positions,id'
'role_id' => 'nullable|integer|exists:roles,id'
```

## Rutas Implementadas

### **Rutas de Organización**
```php
// Prefix: /organization
GET    /areas                    // Listar áreas
POST   /areas                    // Crear área
PUT    /areas/{id}               // Actualizar área
DELETE /areas/{id}               // Eliminar área
GET    /areas/for-select         // Áreas para select

GET    /job-positions            // Listar puestos
POST   /job-positions            // Crear puesto
PUT    /job-positions/{id}       // Actualizar puesto
DELETE /job-positions/{id}       // Eliminar puesto
GET    /job-positions/for-select // Puestos para select
```

### **Rutas de Roles**
```php
// Prefix: /roles
GET    /                         // Listar roles
POST   /                         // Crear rol
GET    /{id}                     // Obtener rol
PUT    /{id}                     // Actualizar rol
DELETE /{id}                     // Eliminar rol
GET    /for-select/list          // Roles para select
GET    /permissions/available    // Permisos disponibles
POST   /{id}/permissions         // Asignar permisos
GET    /statistics/summary       // Estadísticas
```

### **Rutas de Usuarios (Nuevas)**
```php
GET  /users/job-positions-by-area     // Puestos por área
GET  /users/{user}/organizational-info // Info organizacional
POST /users/{user}/check-permissions  // Verificar permisos
```

## Ejemplos de Uso

### **Crear Área con Validación**
```javascript
// Frontend
const areaData = {
    name: "Recursos Humanos",
    parent_id: 1, // Área de Administración
    status: true
};

fetch('/organization/areas', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': token
    },
    body: JSON.stringify(areaData)
})
.then(response => response.json())
.then(data => {
    if (data.success) {
        console.log('Área creada:', data.data);
    } else {
        console.error('Errores:', data.errors);
    }
});
```

### **Asignar Permisos a Rol**
```javascript
const permissions = [
    'documents.create',
    'documents.read',
    'customers.read',
    'items.read'
];

fetch('/roles/5/permissions', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': token
    },
    body: JSON.stringify({ permissions })
})
.then(response => response.json())
.then(data => {
    console.log('Permisos asignados:', data.data);
});
```

### **Verificar Permisos de Usuario**
```javascript
const permissionsToCheck = [
    'documents.create',
    'documents.send'
];

fetch('/users/10/check-permissions', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': token
    },
    body: JSON.stringify({ permissions: permissionsToCheck })
})
.then(response => response.json())
.then(data => {
    console.log('Resultados:', data.data.permissions);
    console.log('Tiene alguno:', data.data.has_any);
    console.log('Tiene todos:', data.data.has_all);
});
```

## Middleware y Seguridad

### **Middleware Aplicados**
- `auth`: Autenticación requerida
- `tenant`: Verificación de tenant activo
- `redirect.level`: Control de acceso por niveles (donde aplique)

### **Validaciones de Seguridad**
- **CSRF Protection**: Todas las rutas POST/PUT/DELETE protegidas
- **Autorización**: Verificación de permisos en controladores
- **Sanitización**: Limpieza automática de datos de entrada
- **Validación de Integridad**: Verificación de relaciones antes de eliminar

## Respuestas de API

### **Formato Estándar de Respuesta**
```json
{
    "success": true|false,
    "message": "Mensaje descriptivo",
    "data": {}, // Datos de respuesta
    "errors": {} // Errores de validación (si aplica)
}
```

### **Códigos de Estado HTTP**
- `200`: Operación exitosa
- `422`: Error de validación
- `404`: Recurso no encontrado
- `500`: Error interno del servidor

## Próximos Pasos

1. **Middleware de Permisos**: Crear middleware para verificación automática
2. **Políticas de Autorización**: Implementar políticas de Laravel
3. **Cache de Permisos**: Optimizar consultas frecuentes
4. **Logs de Auditoría**: Registrar cambios en roles y permisos
5. **Tests Automatizados**: Crear tests para validaciones y controladores
