# Documentación: Frontend Vue.js - Sistema de Organigrama

## Resumen

Se ha implementado un sistema completo de interfaz de usuario usando Vue.js y Element UI para gestionar la estructura organizacional, roles y usuarios del sistema.

## Estructura de Componentes

### **Componente Principal**
- **`OrganizationIndex.vue`** - Componente principal con pestañas para gestión completa

### **Componentes de Diálogo**
- **`AreaDialog.vue`** - Formulario para crear/editar áreas
- **`JobPositionDialog.vue`** - Formulario para crear/editar puestos de trabajo
- **`RoleDialog.vue`** - Formulario para crear/editar roles y permisos
- **`UserDialog.vue`** - Formulario para crear/editar usuarios con organigrama

## Características Principales

### **🎯 Interfaz con Pestañas**
El componente principal está organizado en 3 pestañas principales:

1. **Organigrama**: Gestión de áreas y puestos de trabajo
2. **Roles**: Administración de roles y permisos
3. **Usuarios**: Gestión de usuarios con información organizacional

### **🌳 Vista de Árbol Jerárquico**
- **Componente**: `<el-tree>` con renderizado personalizado
- **Funcionalidades**:
  - Visualización jerárquica de áreas padre-hijo
  - Acciones inline (crear, editar, eliminar)
  - Indicadores de cantidad de puestos por área
  - Selección de área para mostrar puestos relacionados

### **📋 Tablas Interactivas**
- **Puestos de Trabajo**: Tabla filtrada por área seleccionada
- **Roles**: Tabla con información de permisos y usuarios asignados
- **Usuarios**: Tabla con información organizacional completa

### **🔐 Gestión de Permisos Granular**
- **Agrupación por Módulos**: Permisos organizados por funcionalidad
- **Selección Masiva**: Opciones para seleccionar/deseleccionar por módulo
- **Validación en Tiempo Real**: Verificación de permisos críticos

## Componentes Detallados

### **1. OrganizationIndex.vue**

#### **Estructura de Datos**
```javascript
data() {
  return {
    // Tab Management
    activeTab: 'organigrama',
    
    // Loading States
    loadingAreas: false,
    loadingJobPositions: false,
    loadingRoles: false,
    loadingUsers: false,
    
    // Data Collections
    areas: [],
    areasTree: [],
    jobPositions: [],
    roles: [],
    users: [],
    availablePermissions: [],
    
    // Selected Items
    selectedArea: null,
    
    // Dialog Visibility
    areaDialogVisible: false,
    jobPositionDialogVisible: false,
    roleDialogVisible: false,
    userDialogVisible: false
  }
}
```

#### **Métodos Principales**
```javascript
// Gestión de Áreas
loadAreas()                    // Cargar áreas con jerarquía
buildAreasTree(areas)          // Construir estructura de árbol
handleAreaClick(area)          // Seleccionar área
renderTreeNode(h, {node, data}) // Renderizado personalizado del árbol

// Gestión de Puestos
loadJobPositionsByArea(areaId) // Cargar puestos por área
showJobPositionDialog()        // Mostrar formulario de puesto
saveJobPosition(data)          // Guardar puesto de trabajo

// Gestión de Roles
loadRoles()                    // Cargar roles del sistema
loadAvailablePermissions()     // Cargar permisos disponibles
viewRolePermissions(role)      // Ver permisos de un rol

// Gestión de Usuarios
loadUsers()                    // Cargar usuarios con info organizacional
showUserDialog()               // Mostrar formulario de usuario
```

### **2. AreaDialog.vue**

#### **Características**
- **Validación de Referencias Circulares**: Previene que un área sea padre de sí misma
- **Filtrado de Áreas Padre**: Excluye áreas hijas como posibles padres
- **Validación de Nombres**: Verifica unicidad por nivel jerárquico
- **Vista Previa**: Muestra la ruta completa del área

#### **Validaciones Implementadas**
```javascript
validateAreaName(rule, value, callback) {
  // Caracteres especiales
  if (/[<>"']/.test(value)) {
    callback(new Error('Caracteres especiales no permitidos'))
  }
  
  // Nombres duplicados en el mismo nivel
  const duplicate = this.areas.find(area => 
    area.name.toLowerCase() === value.toLowerCase() &&
    area.parent_id === this.form.parent_id &&
    area.id !== this.form.id
  )
  
  if (duplicate) {
    callback(new Error('Ya existe un área con este nombre'))
  }
}
```

### **3. JobPositionDialog.vue**

#### **Características**
- **Vinculación con Áreas**: Automáticamente vincula con área seleccionada
- **Vista Previa**: Muestra cómo se verá el puesto en el sistema
- **Validación de Área Activa**: Solo permite asignar a áreas activas
- **Detección de Funciones Similares**: Advierte sobre puestos duplicados

#### **Funcionalidades Especiales**
```javascript
// Auto-selección de área
watch: {
  selectedArea: {
    handler(newVal) {
      if (newVal && !this.jobPosition) {
        this.form.area_id = newVal.id
      }
    },
    immediate: true
  }
}
```

### **4. RoleDialog.vue**

#### **Características**
- **Gestión de Permisos por Módulos**: Organización clara de permisos
- **Selección Masiva**: Opciones para seleccionar todos los permisos de un módulo
- **Estados Indeterminados**: Indicadores visuales para módulos parcialmente seleccionados
- **Contador de Permisos**: Muestra cantidad de permisos seleccionados

#### **Gestión de Permisos**
```javascript
handleModuleCheckAllChange(module, checked) {
  const modulePermissions = module.permissions.map(p => p.slug)
  
  if (checked) {
    // Agregar todos los permisos del módulo
    modulePermissions.forEach(permission => {
      if (!this.form.permissions.includes(permission)) {
        this.form.permissions.push(permission)
      }
    })
  } else {
    // Remover todos los permisos del módulo
    this.form.permissions = this.form.permissions.filter(permission => 
      !modulePermissions.includes(permission)
    )
  }
}
```

### **5. UserDialog.vue**

#### **Características**
- **Integración Organizacional Completa**: Área, puesto y rol en un solo formulario
- **Filtrado Dinámico**: Puestos filtrados por área seleccionada
- **Vista Previa del Usuario**: Muestra cómo se verá la información organizacional
- **Validación de Contraseñas**: Solo requerida para usuarios nuevos

#### **Lógica de Filtrado**
```javascript
computed: {
  filteredJobPositions() {
    if (!this.form.area_id) return []
    return this.jobPositions.filter(position => 
      position.area_id === this.form.area_id
    )
  }
}

methods: {
  handleAreaChange(areaId) {
    // Limpiar puesto cuando cambia el área
    this.form.job_position_id = null
  }
}
```

## Integración con Backend

### **Endpoints Utilizados**
```javascript
// Áreas
GET    /organization/areas?hierarchical=true
POST   /organization/areas
PUT    /organization/areas/{id}
DELETE /organization/areas/{id}

// Puestos de Trabajo
GET    /organization/job-positions?area_id={id}
POST   /organization/job-positions
PUT    /organization/job-positions/{id}
DELETE /organization/job-positions/{id}

// Roles
GET    /roles
POST   /roles
PUT    /roles/{id}
DELETE /roles/{id}
GET    /roles/permissions/available

// Usuarios
GET    /users/records
POST   /users
PUT    /users/{id}
DELETE /users/{id}
```

### **Manejo de Respuestas**
```javascript
// Formato estándar de respuesta
{
  "success": true|false,
  "message": "Mensaje descriptivo",
  "data": {}, // Datos de respuesta
  "errors": {} // Errores de validación
}

// Manejo en componentes
async loadAreas() {
  try {
    const response = await this.$http.get('/organization/areas?hierarchical=true')
    if (response.data.success) {
      this.areas = response.data.data
      this.areasTree = this.buildAreasTree(response.data.data)
    }
  } catch (error) {
    this.$message.error('Error al cargar las áreas')
    console.error(error)
  }
}
```

## Estilos y UX

### **Diseño Responsivo**
```css
/* Responsive adjustments */
@media (max-width: 768px) {
  .tree-node-actions {
    display: flex; /* Siempre visible en móviles */
  }
  
  .card-header {
    flex-direction: column;
    gap: 10px;
    align-items: stretch;
  }
}
```

### **Estados Visuales**
- **Loading States**: Indicadores de carga en todas las operaciones
- **Empty States**: Mensajes informativos cuando no hay datos
- **Error States**: Manejo visual de errores con mensajes claros
- **Success States**: Confirmaciones visuales de operaciones exitosas

### **Interacciones Avanzadas**
- **Hover Effects**: Acciones que aparecen al pasar el mouse
- **Drag & Drop**: (Preparado para implementación futura)
- **Keyboard Navigation**: Soporte para navegación con teclado
- **Tooltips**: Información adicional en elementos complejos

## Instalación y Configuración

### **1. Registrar Componentes**
```javascript
// En resources/js/app.js o archivo principal
Vue.component('tenant-organization-index', require('./views/tenant/organization/OrganizationIndex.vue').default)
```

### **2. Agregar Rutas**
```javascript
// En routes/web.php
Route::get('organization', function () {
    return view('tenant.organization.index');
})->name('tenant.organization.index');
```

### **3. Crear Vista Blade**
```blade
{{-- resources/views/tenant/organization/index.blade.php --}}
@extends('tenant.layouts.app')

@section('content')
<tenant-organization-index></tenant-organization-index>
@endsection
```

### **4. Compilar Assets**
```bash
npm run dev
# o para producción
npm run production
```

## Uso del Componente

### **Navegación por Pestañas**
1. **Organigrama**: Gestionar estructura de áreas y puestos
2. **Roles**: Administrar roles y permisos del sistema
3. **Usuarios**: Asignar usuarios a estructura organizacional

### **Flujo de Trabajo Típico**
1. **Crear Áreas**: Definir estructura organizacional
2. **Crear Puestos**: Asignar puestos a cada área
3. **Definir Roles**: Crear roles con permisos específicos
4. **Asignar Usuarios**: Vincular usuarios con área, puesto y rol

### **Validaciones en Tiempo Real**
- **Áreas**: Prevención de referencias circulares
- **Puestos**: Verificación de área activa
- **Roles**: Validación de nombres reservados
- **Usuarios**: Consistencia de datos organizacionales

## Próximas Mejoras

### **Funcionalidades Pendientes**
1. **Drag & Drop**: Reorganización visual de áreas
2. **Exportación**: Generar organigramas en PDF
3. **Importación**: Carga masiva desde Excel
4. **Historial**: Registro de cambios organizacionales
5. **Notificaciones**: Alertas de cambios importantes

### **Optimizaciones**
1. **Lazy Loading**: Carga bajo demanda de datos
2. **Virtual Scrolling**: Para listas muy grandes
3. **Cache Local**: Almacenamiento temporal de datos
4. **Offline Support**: Funcionalidad sin conexión

El sistema frontend está completamente integrado con el backend y proporciona una experiencia de usuario moderna y eficiente para la gestión organizacional.
