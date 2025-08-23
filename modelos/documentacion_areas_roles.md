# Documentación: Sistema de Áreas, Puestos de Trabajo y Roles

## Resumen

Se ha implementado un sistema completo de gestión organizacional que incluye:

- **Áreas**: Estructura jerárquica de departamentos/áreas de la empresa
- **Puestos de Trabajo**: Posiciones específicas dentro de cada área
- **Roles**: Sistema de permisos y accesos por rol de usuario

## Estructura de Base de Datos

### Tablas Creadas

#### 1. **areas**
```sql
- id (INT, PK, AUTO_INCREMENT)
- name (VARCHAR) - Nombre del área
- parent_id (INT, FK, NULLABLE) - Área padre (para jerarquía)
- status (BOOLEAN, DEFAULT TRUE) - Estado activo/inactivo
- created_at, updated_at (TIMESTAMPS)
```

#### 2. **job_positions**
```sql
- id (INT, PK, AUTO_INCREMENT)
- name (VARCHAR) - Nombre del puesto
- area_id (INT, FK) - Área a la que pertenece
- status (BOOLEAN, DEFAULT TRUE) - Estado activo/inactivo
- created_at, updated_at (TIMESTAMPS)
```

#### 3. **roles**
```sql
- id (INT, PK, AUTO_INCREMENT)
- name (VARCHAR, UNIQUE) - Nombre del rol
- description (TEXT, NULLABLE) - Descripción del rol
- created_at, updated_at (TIMESTAMPS)
```

#### 4. **role_has_permissions**
```sql
- id (INT, PK, AUTO_INCREMENT)
- role_id (INT, FK) - Rol
- permission_slug (VARCHAR) - Slug del permiso
- created_at, updated_at (TIMESTAMPS)
```

#### 5. **users** (modificada)
```sql
- job_position_id (INT, FK, NULLABLE) - Puesto de trabajo asignado
- role_id (INT, FK, NULLABLE) - Rol asignado
```

## Modelos Eloquent

### Area
```php
namespace App\Models\Tenant;

class Area extends Model
{
    use UsesTenantConnection;
    
    // Relaciones
    public function parent()        // Área padre
    public function children()      // Áreas hijas
    public function jobPositions()  // Puestos de trabajo
    
    // Métodos útiles
    public function isRoot()        // Es área raíz
    public function hasChildren()   // Tiene áreas hijas
    public function getLevel()      // Nivel jerárquico
    public function getFullPath()   // Ruta completa
}
```

### JobPosition
```php
namespace App\Models\Tenant;

class JobPosition extends Model
{
    use UsesTenantConnection;
    
    // Relaciones
    public function area()          // Área a la que pertenece
    public function users()         // Usuarios con este puesto
    
    // Métodos útiles
    public function getFullNameAttribute()    // Nombre completo (área + puesto)
    public function hasUsers()               // Tiene usuarios asignados
}
```

### Role
```php
namespace App\Models\Tenant;

class Role extends Model
{
    use UsesTenantConnection;
    
    // Relaciones
    public function users()         // Usuarios con este rol
    public function permissions()   // Permisos del rol
    
    // Métodos útiles
    public function hasPermission($slug)     // Verificar permiso
    public function givePermission($slug)    // Asignar permiso
    public function revokePermission($slug)  // Revocar permiso
    public function syncPermissions($array)  // Sincronizar permisos
}
```

### User (actualizado)
```php
namespace App\Models\Tenant;

class User extends Authenticatable
{
    use UsesTenantConnection;
    
    // Nuevas relaciones
    public function jobPosition()   // Puesto de trabajo
    public function role()          // Rol asignado
    
    // Nuevos métodos de permisos
    public function hasPermission($slug)         // Verificar permiso
    public function hasAnyPermission($array)     // Verificar algún permiso
    public function hasAllPermissions($array)    // Verificar todos los permisos
    
    // Métodos informativos
    public function getAreaName()               // Nombre del área
    public function getJobPositionName()        // Nombre del puesto
    public function getRoleName()               // Nombre del rol
    public function getFullJobDescription()     // Descripción completa
}
```

## Uso Práctico

### 1. Crear Estructura Organizacional

```php
// Crear área principal
$ventas = Area::create([
    'name' => 'Ventas',
    'parent_id' => null,
    'status' => true,
]);

// Crear sub-área
$ventasOnline = Area::create([
    'name' => 'Ventas Online',
    'parent_id' => $ventas->id,
    'status' => true,
]);

// Crear puesto de trabajo
$vendedor = JobPosition::create([
    'name' => 'Vendedor Senior',
    'area_id' => $ventas->id,
    'status' => true,
]);
```

### 2. Gestionar Roles y Permisos

```php
// Crear rol
$role = Role::create([
    'name' => 'Vendedor',
    'description' => 'Acceso a funcionalidades de ventas',
]);

// Asignar permisos
$role->givePermission('documents.create');
$role->givePermission('customers.read');

// Sincronizar múltiples permisos
$role->syncPermissions([
    'documents.create',
    'documents.read',
    'customers.read',
    'customers.create',
]);
```

### 3. Asignar a Usuarios

```php
// Asignar puesto y rol a usuario
$user = User::find(1);
$user->update([
    'job_position_id' => $vendedor->id,
    'role_id' => $role->id,
]);

// Verificar permisos
if ($user->hasPermission('documents.create')) {
    // Usuario puede crear documentos
}

// Verificar múltiples permisos
if ($user->hasAnyPermission(['documents.create', 'documents.update'])) {
    // Usuario puede crear O actualizar documentos
}
```

### 4. Consultas Útiles

```php
// Obtener áreas activas para select
$areas = Area::getForSelect();

// Obtener puestos por área
$puestos = JobPosition::whereArea($areaId)->get();

// Obtener usuarios por rol
$vendedores = User::whereHas('role', function($query) {
    $query->where('name', 'Vendedor');
})->get();

// Obtener jerarquía completa de áreas
$area = Area::with('children.children')->whereNull('parent_id')->get();
```

## Migraciones

Para ejecutar las migraciones:

```bash
# Ejecutar migraciones específicas
php artisan migrate --path=database/migrations/tenant/2025_01_17_000001_create_areas_table.php
php artisan migrate --path=database/migrations/tenant/2025_01_17_000002_create_job_positions_table.php
php artisan migrate --path=database/migrations/tenant/2025_01_17_000003_create_roles_table.php
php artisan migrate --path=database/migrations/tenant/2025_01_17_000004_create_role_has_permissions_table.php
php artisan migrate --path=database/migrations/tenant/2025_01_17_000005_add_job_position_and_role_to_users_table.php

# O ejecutar todas las migraciones pendientes
php artisan migrate
```

## Seeder

Para poblar con datos iniciales:

```bash
php artisan db:seed --class=Database\\Seeders\\Tenant\\AreasAndRolesSeeder
```

## Permisos Sugeridos

### Documentos
- `documents.create` - Crear documentos
- `documents.read` - Ver documentos
- `documents.update` - Editar documentos
- `documents.delete` - Eliminar documentos
- `documents.send` - Enviar a SUNAT

### Productos
- `items.create` - Crear productos
- `items.read` - Ver productos
- `items.update` - Editar productos
- `items.delete` - Eliminar productos

### Clientes
- `customers.create` - Crear clientes
- `customers.read` - Ver clientes
- `customers.update` - Editar clientes
- `customers.delete` - Eliminar clientes

### Reportes
- `reports.read` - Ver reportes
- `reports.export` - Exportar reportes

### Inventario
- `inventory.create` - Crear movimientos
- `inventory.read` - Ver inventario
- `inventory.update` - Actualizar stock
- `inventory.delete` - Eliminar movimientos

### Configuración
- `settings.read` - Ver configuración
- `settings.update` - Modificar configuración

## Consideraciones de Seguridad

1. **Validación de Permisos**: Siempre verificar permisos en controladores
2. **Middleware**: Crear middleware para verificación automática
3. **Políticas**: Implementar políticas de Laravel para control granular
4. **Auditoría**: Registrar cambios en roles y permisos

## Próximos Pasos

1. Crear middleware para verificación de permisos
2. Implementar políticas de autorización
3. Crear interfaces de usuario para gestión
4. Agregar logs de auditoría
5. Implementar cache para permisos frecuentes
