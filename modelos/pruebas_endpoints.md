# Pruebas de Endpoints - Sistema de Organigrama

## Guía de Pruebas para los Controladores Implementados

### **Requisitos Previos**
1. Ejecutar migraciones: `php artisan migrate`
2. Ejecutar seeder: `php artisan db:seed --class=Database\\Seeders\\Tenant\\AreasAndRolesSeeder`
3. Tener un usuario autenticado en el tenant

## 1. **Pruebas de OrganizationController**

### **Obtener Áreas**
```bash
# Listar todas las áreas
GET /organization/areas

# Listar áreas con estructura jerárquica
GET /organization/areas?hierarchical=true

# Filtrar áreas activas
GET /organization/areas?status=true

# Obtener áreas para select
GET /organization/areas/for-select
```

**Respuesta Esperada:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Administración",
            "parent_id": null,
            "parent_name": null,
            "status": true,
            "level": 0,
            "full_path": "Administración",
            "has_children": true,
            "job_positions_count": 3,
            "children": [...]
        }
    ],
    "message": "Áreas obtenidas exitosamente"
}
```

### **Crear Área**
```bash
POST /organization/areas
Content-Type: application/json

{
    "name": "Tecnología",
    "parent_id": null,
    "status": true
}
```

### **Crear Sub-área**
```bash
POST /organization/areas
Content-Type: application/json

{
    "name": "Desarrollo",
    "parent_id": 1,
    "status": true
}
```

### **Obtener Puestos de Trabajo**
```bash
# Listar todos los puestos
GET /organization/job-positions

# Filtrar por área
GET /organization/job-positions?area_id=1

# Obtener para select
GET /organization/job-positions/for-select
```

### **Crear Puesto de Trabajo**
```bash
POST /organization/job-positions
Content-Type: application/json

{
    "name": "Desarrollador Senior",
    "area_id": 1,
    "status": true
}
```

## 2. **Pruebas de RoleController**

### **Obtener Roles**
```bash
# Listar todos los roles
GET /roles

# Buscar roles
GET /roles?search=admin

# Obtener rol específico
GET /roles/1

# Obtener para select
GET /roles/for-select/list
```

**Respuesta Esperada:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Super Administrador",
            "description": "Acceso completo a todas las funcionalidades",
            "users_count": 0,
            "permissions_count": 25,
            "permissions": ["users.create", "users.read", "..."],
            "has_users": false
        }
    ],
    "message": "Roles obtenidos exitosamente"
}
```

### **Crear Rol**
```bash
POST /roles
Content-Type: application/json

{
    "name": "Editor",
    "description": "Puede editar contenido pero no administrar usuarios",
    "permissions": [
        "documents.create",
        "documents.read",
        "documents.update",
        "items.read",
        "customers.read"
    ]
}
```

### **Obtener Permisos Disponibles**
```bash
GET /roles/permissions/available
```

**Respuesta Esperada:**
```json
{
    "success": true,
    "data": [
        {
            "module": "documents",
            "permissions": [
                {
                    "slug": "documents.create",
                    "action": "create",
                    "description": "Crear documentos"
                },
                {
                    "slug": "documents.read",
                    "action": "read",
                    "description": "Ver documentos"
                }
            ]
        }
    ]
}
```

### **Asignar Permisos**
```bash
POST /roles/1/permissions
Content-Type: application/json

{
    "permissions": [
        "documents.create",
        "documents.read",
        "items.read"
    ]
}
```

### **Estadísticas de Roles**
```bash
GET /roles/statistics/summary
```

## 3. **Pruebas de UserController (Nuevas Funcionalidades)**

### **Obtener Puestos por Área**
```bash
GET /users/job-positions-by-area?area_id=1
```

**Respuesta Esperada:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Gerente General",
            "description": "Administración - Gerente General"
        },
        {
            "id": 2,
            "name": "Administrador",
            "description": "Administración - Administrador"
        }
    ],
    "message": "Puestos de trabajo obtenidos exitosamente"
}
```

### **Información Organizacional del Usuario**
```bash
GET /users/1/organizational-info
```

**Respuesta Esperada:**
```json
{
    "success": true,
    "data": {
        "area_name": "Administración",
        "job_position_name": "Gerente General",
        "role_name": "Super Administrador",
        "full_job_description": "Administración - Gerente General",
        "permissions": ["users.create", "users.read", "..."]
    },
    "message": "Información organizacional obtenida exitosamente"
}
```

### **Verificar Permisos del Usuario**
```bash
POST /users/1/check-permissions
Content-Type: application/json

{
    "permissions": [
        "documents.create",
        "documents.send",
        "users.delete"
    ]
}
```

**Respuesta Esperada:**
```json
{
    "success": true,
    "data": {
        "user_id": 1,
        "user_name": "Administrador",
        "role_name": "Super Administrador",
        "permissions": {
            "documents.create": true,
            "documents.send": true,
            "users.delete": true
        },
        "has_any": true,
        "has_all": true
    },
    "message": "Permisos verificados exitosamente"
}
```

### **Crear Usuario con Organigrama**
```bash
POST /users
Content-Type: application/json

{
    "name": "Juan Pérez",
    "email": "juan.perez@empresa.com",
    "password": "password123",
    "password_confirmation": "password123",
    "establishment_id": 1,
    "job_position_id": 2,
    "role_id": 3,
    "type": "seller"
}
```

## 4. **Pruebas de Validación**

### **Error de Validación - Área**
```bash
POST /organization/areas
Content-Type: application/json

{
    "name": "",
    "parent_id": 999,
    "status": "invalid"
}
```

**Respuesta Esperada (422):**
```json
{
    "success": false,
    "message": "Error de validación",
    "errors": {
        "name": ["El nombre del área es obligatorio."],
        "parent_id": ["El área padre seleccionada no existe."],
        "status": ["El estado del área debe ser verdadero o falso."]
    }
}
```

### **Error de Referencia Circular - Área**
```bash
PUT /organization/areas/1
Content-Type: application/json

{
    "name": "Administración",
    "parent_id": 3,  // Donde 3 es hijo de 1
    "status": true
}
```

**Respuesta Esperada (422):**
```json
{
    "success": false,
    "message": "No se puede asignar como área padre a sí misma o a una de sus áreas hijas"
}
```

### **Error de Puesto Duplicado**
```bash
POST /organization/job-positions
Content-Type: application/json

{
    "name": "Gerente General",  // Ya existe en la misma área
    "area_id": 1,
    "status": true
}
```

**Respuesta Esperada (422):**
```json
{
    "success": false,
    "message": "Error de validación",
    "errors": {
        "name": ["Ya existe un puesto de trabajo con este nombre en la misma área."]
    }
}
```

### **Error de Rol con Nombre Reservado**
```bash
POST /roles
Content-Type: application/json

{
    "name": "admin",
    "description": "Rol de administrador"
}
```

**Respuesta Esperada (422):**
```json
{
    "success": false,
    "message": "Error de validación",
    "errors": {
        "name": ["El nombre del rol no puede usar nombres reservados del sistema."]
    }
}
```

## 5. **Pruebas de Eliminación con Dependencias**

### **Intentar Eliminar Área con Hijos**
```bash
DELETE /organization/areas/1  # Área que tiene sub-áreas
```

**Respuesta Esperada (422):**
```json
{
    "success": false,
    "message": "No se puede eliminar un área que tiene áreas hijas. Elimine primero las áreas hijas."
}
```

### **Intentar Eliminar Puesto con Usuarios**
```bash
DELETE /organization/job-positions/1  # Puesto que tiene usuarios asignados
```

**Respuesta Esperada (422):**
```json
{
    "success": false,
    "message": "No se puede eliminar un puesto de trabajo que tiene usuarios asignados."
}
```

### **Intentar Eliminar Rol con Usuarios**
```bash
DELETE /roles/1  # Rol que tiene usuarios asignados
```

**Respuesta Esperada (422):**
```json
{
    "success": false,
    "message": "No se puede eliminar un rol que tiene usuarios asignados."
}
```

## 6. **Comandos de Verificación**

### **Verificar Datos en Base de Datos**
```sql
-- Verificar áreas creadas
SELECT * FROM areas ORDER BY parent_id, name;

-- Verificar puestos de trabajo
SELECT jp.*, a.name as area_name 
FROM job_positions jp 
JOIN areas a ON jp.area_id = a.id;

-- Verificar roles y permisos
SELECT r.name, COUNT(rhp.id) as permissions_count
FROM roles r 
LEFT JOIN role_has_permissions rhp ON r.id = rhp.role_id 
GROUP BY r.id, r.name;

-- Verificar usuarios con organigrama
SELECT u.name, a.name as area, jp.name as position, r.name as role
FROM users u
LEFT JOIN job_positions jp ON u.job_position_id = jp.id
LEFT JOIN areas a ON jp.area_id = a.id
LEFT JOIN roles r ON u.role_id = r.id;
```

### **Verificar Rutas Registradas**
```bash
php artisan route:list | grep -E "(organization|roles|users)"
```

## 7. **Herramientas de Prueba Recomendadas**

### **Postman Collection**
Crear una colección de Postman con todas las rutas para pruebas sistemáticas.

### **Insomnia**
Alternativa a Postman para pruebas de API.

### **cURL Examples**
```bash
# Ejemplo con autenticación
curl -X GET "http://tu-dominio.test/organization/areas" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer tu-token" \
  -H "X-CSRF-TOKEN: tu-csrf-token"
```

### **Laravel Tinker**
```bash
php artisan tinker

# Verificar modelos
App\Models\Tenant\Area::with('children', 'jobPositions')->get();
App\Models\Tenant\Role::with('permissions')->get();
```

## Notas Importantes

1. **Autenticación**: Todas las rutas requieren autenticación
2. **CSRF Token**: Las rutas POST/PUT/DELETE requieren token CSRF
3. **Tenant**: Asegúrate de estar en el contexto del tenant correcto
4. **Permisos**: Algunos endpoints pueden requerir permisos específicos
5. **Validación**: Todos los endpoints tienen validación robusta implementada
