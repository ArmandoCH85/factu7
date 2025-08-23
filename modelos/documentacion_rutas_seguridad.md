# Documentación: Rutas y Sistema de Seguridad - Módulo de Organigrama

## Resumen

Se ha implementado un sistema completo de rutas y seguridad para el módulo de organigrama, incluyendo middleware de permisos, configuración de seguridad y helper para gestión de permisos.

## Archivos Implementados

### **🛣️ Rutas**
1. **`routes/web.php`** (actualizado) - Ruta principal para la vista
2. **`routes/api.php`** (actualizado) - Rutas API con middleware de permisos

### **🔒 Sistema de Seguridad**
1. **`app/Http/Middleware/PermissionMiddleware.php`** - Middleware de verificación de permisos
2. **`app/Http/Kernel.php`** (actualizado) - Registro del middleware
3. **`config/permissions.php`** - Configuración de permisos del sistema
4. **`app/Helpers/PermissionHelper.php`** - Helper para gestión de permisos

### **🎨 Vista**
1. **`resources/views/tenant/organization/index.blade.php`** - Vista principal del módulo

### **📊 Modelos Actualizados**
1. **`app/Models/Tenant/User.php`** (actualizado) - Métodos de permisos
2. **`app/Models/Tenant/Role.php`** (actualizado) - Métodos de permisos
3. **`app/Models/Tenant/RoleHasPermission.php`** (existente) - Gestión de permisos

## Sistema de Rutas

### **Rutas Web**
```php
// Vista principal del módulo
Route::get('organization', 'Tenant\OrganizationController@index')
    ->name('tenant.organization.index')
    ->middleware(['auth', 'tenant', 'permission:organization.read']);
```

### **Rutas API Protegidas**

#### **Gestión de Áreas**
```php
// Prefix: /api/organization/areas
GET    /                    // Listar áreas (permission:organization.read)
GET    /for-select          // Áreas para select (permission:organization.read)
POST   /                    // Crear área (permission:organization.create)
PUT    /{id}                // Actualizar área (permission:organization.update)
DELETE /{id}                // Eliminar área (permission:organization.delete)
```

#### **Gestión de Puestos de Trabajo**
```php
// Prefix: /api/organization/job-positions
GET    /                    // Listar puestos (permission:organization.read)
GET    /for-select          // Puestos para select (permission:organization.read)
POST   /                    // Crear puesto (permission:organization.create)
PUT    /{id}                // Actualizar puesto (permission:organization.update)
DELETE /{id}                // Eliminar puesto (permission:organization.delete)
```

#### **Gestión de Roles**
```php
// Prefix: /api/roles
GET    /                    // Listar roles (permission:roles.read)
GET    /{id}                // Obtener rol (permission:roles.read)
GET    /for-select/list     // Roles para select (permission:roles.read)
GET    /permissions/available // Permisos disponibles (permission:roles.read)
GET    /statistics/summary  // Estadísticas (permission:roles.read)
POST   /                    // Crear rol (permission:roles.create)
PUT    /{id}                // Actualizar rol (permission:roles.update)
POST   /{id}/permissions    // Asignar permisos (permission:roles.update)
DELETE /{id}                // Eliminar rol (permission:roles.delete)
```

#### **Usuarios con Organigrama**
```php
// Prefix: /api/users
GET    /job-positions-by-area     // Puestos por área (permission:users.read)
GET    /{user}/organizational-info // Info organizacional (permission:users.read)
POST   /{user}/check-permissions  // Verificar permisos (permission:users.update)
```

## Sistema de Permisos

### **Middleware de Permisos**

#### **Uso del Middleware**
```php
// En rutas
Route::get('/protected-route', 'Controller@method')
    ->middleware('permission:module.action');

// En controladores
public function __construct()
{
    $this->middleware('permission:organization.read')->only(['index']);
    $this->middleware('permission:organization.create')->only(['store']);
}
```

#### **Características del Middleware**
- ✅ **Verificación de Autenticación**: Usuario debe estar logueado
- ✅ **Verificación de Permisos**: Usuario debe tener el permiso específico
- ✅ **Verificación de Estado**: Usuario debe estar activo
- ✅ **Logging de Auditoría**: Registro de accesos para seguridad
- ✅ **Respuestas Diferenciadas**: JSON para API, redirect para web

#### **Respuestas del Middleware**
```json
// Usuario no autenticado (401)
{
    "success": false,
    "message": "Usuario no autenticado",
    "error_code": "UNAUTHORIZED",
    "redirect": "/login"
}

// Usuario sin permisos (403)
{
    "success": false,
    "message": "No tienes permisos para acceder a esta funcionalidad (Permiso requerido: organization.create)",
    "error_code": "FORBIDDEN",
    "required_permission": "organization.create",
    "user_permissions": ["organization.read", "users.read"]
}
```

### **Configuración de Permisos**

#### **Permisos Disponibles**
```php
// config/permissions.php
'permissions' => [
    'organization' => [
        'organization.read' => 'Ver organización',
        'organization.create' => 'Crear estructura organizacional',
        'organization.update' => 'Editar estructura organizacional',
        'organization.delete' => 'Eliminar estructura organizacional',
    ],
    'roles' => [
        'roles.read' => 'Ver roles',
        'roles.create' => 'Crear roles',
        'roles.update' => 'Editar roles',
        'roles.delete' => 'Eliminar roles',
    ],
    // ... más módulos
]
```

#### **Permisos Críticos**
```php
'critical_permissions' => [
    'users.create',
    'users.update',
    'users.delete',
    'roles.create',
    'roles.update',
    'roles.delete',
    'settings.update',
    'organization.delete',
]
```

#### **Nombres Reservados**
```php
'reserved_role_names' => [
    'system', 'root', 'admin', 'administrator', 'superadmin'
]
```

### **Helper de Permisos**

#### **Métodos Principales**
```php
// Obtener permisos disponibles
PermissionHelper::getAvailablePermissions()

// Verificar si un permiso es crítico
PermissionHelper::isCriticalPermission('users.delete')

// Verificar nombre reservado
PermissionHelper::isReservedRoleName('admin')

// Obtener permisos por defecto
PermissionHelper::getDefaultPermissions('seller')

// Sincronizar permisos de rol
PermissionHelper::syncRolePermissions($roleId, $permissions)

// Crear rol con permisos
PermissionHelper::createRoleWithPermissions($name, $description, $permissions)

// Obtener estadísticas
PermissionHelper::getPermissionStatistics()
```

## Métodos de Usuario y Rol

### **Métodos del Usuario (HasPermissions Trait)**
```php
// Verificar permiso específico
$user->hasPermission('organization.create')

// Verificar alguno de varios permisos
$user->hasAnyPermission(['organization.create', 'organization.update'])

// Verificar todos los permisos
$user->hasAllPermissions(['organization.read', 'organization.create'])

// Obtener todos los permisos
$user->getPermissionSlugs()

// Verificar si está activo
$user->isActive()

// Verificar si es administrador
$user->isAdmin()

// Verificar capacidades específicas
$user->canManageUsers()
$user->canManageOrganization()
$user->canManageRoles()
```

### **Métodos del Rol (RoleHasPermissions Trait)**
```php
// Verificar si el rol tiene un permiso
$role->hasPermission('organization.create')

// Obtener permisos del rol
$role->getPermissionSlugs()

// Verificar si tiene usuarios asignados
$role->hasUsers()
```

## Seguridad Implementada

### **Niveles de Protección**

#### **1. Autenticación**
- Middleware `auth` en todas las rutas protegidas
- Verificación de sesión activa
- Redirección automática al login si no está autenticado

#### **2. Autorización**
- Middleware `permission` con permisos específicos
- Verificación granular por acción (create, read, update, delete)
- Respuestas diferenciadas según tipo de request

#### **3. Validación de Estado**
- Verificación de usuario activo
- Verificación de tenant válido
- Middleware `locked.tenant` para tenants suspendidos

#### **4. Auditoría**
- Logging de accesos a funcionalidades protegidas
- Registro de IP, user agent y timestamp
- Configuración opcional para producción

### **Configuración de Seguridad**

#### **Variables de Entorno**
```env
# Habilitar logging de permisos
PERMISSIONS_LOG_ACCESS=false

# Configuración de sesión
SESSION_LIFETIME=120
SESSION_SECURE_COOKIES=true

# Configuración de autenticación
AUTH_PASSWORD_TIMEOUT=10800
```

#### **Configuración de Middleware**
```php
// app/Http/Kernel.php
protected $routeMiddleware = [
    'auth' => \App\Http\Middleware\Authenticate::class,
    'tenant' => \Hyn\Tenancy\Middleware\Hostname::class,
    'locked.tenant' => \App\Http\Middleware\LockedTenant::class,
    'permission' => \App\Http\Middleware\PermissionMiddleware::class,
];
```

## Uso en el Frontend

### **Configuración Global**
```javascript
// En la vista Blade
window.organizationConfig = {
    permissions: {
        create: @json(auth()->user()->hasPermission('organization.create')),
        update: @json(auth()->user()->hasPermission('organization.update')),
        delete: @json(auth()->user()->hasPermission('organization.delete')),
        manageRoles: @json(auth()->user()->hasPermission('roles.create')),
        manageUsers: @json(auth()->user()->hasPermission('users.create'))
    },
    user: {
        id: {{ auth()->user()->id }},
        name: '{{ auth()->user()->name }}',
        type: '{{ auth()->user()->type }}',
        role: '{{ auth()->user()->getRoleName() ?? 'Sin rol' }}'
    }
};
```

### **Verificación en Vue.js**
```javascript
// En componentes Vue
computed: {
    canCreateAreas() {
        return window.organizationConfig.permissions.create
    },
    canDeleteAreas() {
        return window.organizationConfig.permissions.delete
    }
},

methods: {
    showCreateButton() {
        return this.canCreateAreas
    }
}
```

## Instalación y Configuración

### **1. Registrar Middleware**
```bash
# Ya está registrado en app/Http/Kernel.php
'permission' => \App\Http\Middleware\PermissionMiddleware::class,
```

### **2. Publicar Configuración**
```bash
# Copiar config/permissions.php al proyecto
# Ajustar permisos según necesidades del sistema
```

### **3. Aplicar Traits a Modelos**
```php
// En User.php
use App\Http\Middleware\HasPermissions;

class User extends Authenticatable
{
    use HasPermissions;
}

// En Role.php
use App\Http\Middleware\RoleHasPermissions;

class Role extends Model
{
    use RoleHasPermissions;
}
```

### **4. Configurar Rutas**
```php
// Aplicar middleware a rutas que requieren permisos
Route::middleware('permission:module.action')->group(function () {
    // Rutas protegidas
});
```

## Próximas Mejoras

### **Funcionalidades Pendientes**
1. **Cache de Permisos**: Optimizar consultas frecuentes
2. **Políticas de Laravel**: Implementar políticas nativas
3. **Roles Jerárquicos**: Herencia de permisos entre roles
4. **Permisos Temporales**: Asignación con fecha de expiración
5. **Auditoría Avanzada**: Dashboard de accesos y seguridad

### **Optimizaciones**
1. **Lazy Loading**: Carga bajo demanda de permisos
2. **Middleware Groups**: Agrupación de middlewares comunes
3. **Rate Limiting**: Límites de requests por usuario
4. **Session Security**: Mejoras en seguridad de sesiones

El sistema de rutas y seguridad está completamente implementado y proporciona una base sólida para la gestión de permisos granulares en el módulo de organigrama.
