# Módulo Leads - Facturador PRO 7

## Descripción

El módulo **Leads** proporciona funcionalidad completa para la gestión de prospectos de clientes (leads) en el sistema Facturador PRO 7. Permite a las empresas gestionar de manera eficiente sus leads desde el primer contacto hasta la conversión en clientes.

## Características

### 🎯 Gestión de Leads
- **CRUD Completo**: Crear, leer, actualizar y eliminar leads
- **Estados del Lead**: Nuevo, Contactado, Calificado, Ganado, Perdido
- **Fuentes de Origen**: Facebook, Instagram, Google, Recomendación, etc.
- **Filtros Avanzados**: Por estado, origen y búsqueda por texto
- **Estadísticas en Tiempo Real**: Dashboard con métricas de conversión

### 📊 Campos de Información
- Nombre del contacto
- Email (único por tenant)
- Teléfono
- Puesto/Cargo
- Empresa/Marca
- Origen del lead
- Monto estimado del ticket
- Estado actual

### 🔧 Funcionalidades Técnicas
- **Multi-tenant**: Cada empresa maneja sus propios leads
- **Validaciones Robustas**: Frontend y backend
- **API REST**: Endpoints para integración externa
- **Interfaz Responsiva**: Compatible con dispositivos móviles
- **Búsqueda y Filtros**: Sistema de búsqueda avanzado

## Instalación

El módulo está integrado automáticamente en el sistema. Para verificar su estado:

```bash
php artisan module:list
```

## Estructura del Módulo

```
modules/Leads/
├── Config/
│   └── config.php                 # Configuración del módulo
├── Database/Migrations/
│   └── *_create_leads_table.php   # Migración de la tabla leads
├── Http/Controllers/
│   └── LeadController.php         # Controlador principal
├── Models/
│   └── Lead.php                   # Modelo Eloquent
├── Providers/
│   ├── LeadsServiceProvider.php   # Service Provider principal
│   └── RouteServiceProvider.php   # Provider de rutas
├── Resources/views/
│   └── leads/                     # Vistas Blade
├── Routes/
│   ├── web.php                    # Rutas web
│   └── api.php                    # Rutas API
└── module.json                    # Definición del módulo
```

## Rutas

### Rutas Web
- `GET /leads` - Lista de leads
- `GET /leads/create` - Formulario de creación
- `POST /leads` - Guardar nuevo lead
- `GET /leads/{lead}` - Ver detalle del lead
- `GET /leads/{lead}/edit` - Formulario de edición
- `PUT /leads/{lead}` - Actualizar lead
- `DELETE /leads/{lead}` - Eliminar lead

### Rutas API
- `GET /api/leads` - Lista de leads (JSON)
- `POST /api/leads` - Crear lead (JSON)
- `GET /api/leads/{lead}` - Obtener lead (JSON)
- `PUT /api/leads/{lead}` - Actualizar lead (JSON)
- `DELETE /api/leads/{lead}` - Eliminar lead (JSON)
- `GET /api/leads/stats/summary` - Estadísticas

## Configuración

El archivo `Config/config.php` contiene:

- Estados disponibles para leads
- Fuentes de origen predefinidas
- Permisos del módulo
- Configuraciones específicas

## Base de Datos

### Tabla: `leads`

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | bigint | Clave primaria |
| name | string | Nombre del contacto |
| email | string | Email (único) |
| phone | string | Teléfono (opcional) |
| job_title | string | Puesto (opcional) |
| source | string | Origen del lead |
| brand_name | string | Empresa (opcional) |
| ticket_amount | decimal | Monto estimado |
| status | string | Estado actual |
| created_at | timestamp | Fecha de creación |
| updated_at | timestamp | Fecha de actualización |

## Uso

### Desde el Panel Web
1. Acceder a la sección "Leads" en el menú principal
2. Ver lista de leads con filtros disponibles
3. Crear nuevos leads usando el formulario
4. Editar leads existentes
5. Ver estadísticas en el dashboard

### Desde la API
```php
// Obtener todos los leads
$response = Http::get('/api/leads');

// Crear un nuevo lead
$response = Http::post('/api/leads', [
    'name' => 'Juan Pérez',
    'email' => 'juan@ejemplo.com',
    'source' => 'Facebook',
    'status' => 'new'
]);
```

## Permisos

El módulo incluye los siguientes permisos:
- `leads.index` - Ver lista de leads
- `leads.create` - Crear leads
- `leads.show` - Ver detalle de leads
- `leads.edit` - Editar leads
- `leads.delete` - Eliminar leads
- `leads.export` - Exportar leads

## Integración

El módulo se integra seamlessly con:
- Sistema de usuarios y permisos
- Base de datos multi-tenant
- Interfaz principal del sistema
- API para aplicaciones móviles

## Desarrollo

Para desarrollo adicional:

1. Los modelos extienden la funcionalidad base del tenant
2. Las vistas utilizan el layout principal del sistema
3. Las rutas siguen las convenciones RESTful
4. El código sigue los estándares PSR

## Soporte

Este módulo es parte del sistema Facturador PRO 7 y sigue las mismas convenciones y estándares del core del sistema.