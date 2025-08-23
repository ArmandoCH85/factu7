TICKET DE IMPLEMENTACIÓN: Módulo de Recursos Humanos (Tenancy)
1. Resumen del Requerimiento
Desarrollar un nuevo módulo de Recursos Humanos para la gestión de trabajadores, horarios, control de asistencia y registro de pagos. Esta funcionalidad debe ser implementada exclusivamente en el nivel de Tenancy (Hijo) de la aplicación Facturador PRO 7.
2. Contexto Arquitectónico Crítico
Aplicación: Facturador PRO 7 (Laravel 5.7).
Alcance: TENANCY (HIJO) ÚNICAMENTE. No realizar cambios en la base de datos o lógica del sistema system (Padre).
Arquitectura:
El sistema es Multi-Tenant (hyn/multi-tenant).
El sistema es Modular (nwidart/laravel-modules). La nueva funcionalidad debe encapsularse en un nuevo módulo llamado HumanResources.
Base de Datos (Tenant):
Todos los nuevos modelos deben extender App\Models\Tenant\ModelTenant para asegurar la correcta conexión a la base de datos del tenant.
Sigue las convenciones de nomenclatura existentes (snake_case para tablas/columnas, claves foráneas terminadas en _id).
Frontend:
Las vistas deben ser creadas obligatoriamente con Blade.
La interfaz debe ser consistente con los estilos existentes (Bootstrap).
3. Modelo de Datos Requerido (Tablas en la BD del Tenant)
Define las siguientes entidades con sus migraciones y modelos correspondientes dentro del módulo HumanResources:
Tabla: workers
Descripción: Almacena los datos maestros de cada trabajador.
Columnas Clave: id, name, document_type_id (FK a cat_identity_document_types), document_number (único), position, establishment_id (FK a establishments), active (booleano).
Relaciones: belongsTo(Establishment), belongsTo(IdentityDocumentType).
Tabla: worker_schedules
Descripción: Horarios semanales fijos para cada trabajador.
Columnas Clave: id, worker_id (FK a workers), day_of_week (enum), entry_time, departure_time, lunch_entry_time, lunch_departure_time.
Relaciones: belongsTo(Worker).
Tabla: worker_attendances
Descripción: Registro diario de marcajes de asistencia.
Columnas Clave: id, worker_id (FK a workers), date, entry_check (datetime), departure_check (datetime), lunch_entry_check (datetime), lunch_departure_check (datetime), status (string: 'Puntual', 'Tardanza', 'Ausente'), observations.
Relaciones: belongsTo(Worker).
Tabla: worker_payments
Descripción: Historial de pagos realizados a los trabajadores.
Columnas Clave: id, worker_id (FK a workers), payment_date, payment_month, payment_year, amount (decimal), payment_method_type_id (FK a payment_method_types), reference.
Relaciones: belongsTo(Worker).
4. Lógica de Negocio y Funcionalidades
Gestión de Trabajadores (CRUD):
Implementar un CRUD completo para la entidad Worker.
En el formulario de edición de un trabajador, se debe poder visualizar y gestionar sus horarios (worker_schedules).
Control de Asistencia:
Crear una interfaz para registrar los marcajes diarios (worker_attendances).
Algoritmo de Detección de Tardanza (Requerimiento Clave): Al guardar un marcaje de entrada (entry_check), el sistema debe compararlo con la hora de entrada programada (worker_schedules.entry_time) para ese día. Si el marcaje es posterior, el status del registro de asistencia debe guardarse automáticamente como 'Tardanza'.
Gestión de Pagos:
Implementar un formulario para registrar nuevos pagos (worker_payments).
El formulario debe permitir seleccionar al trabajador de una lista desplegable.
Implementar una vista que muestre el historial de pagos, con capacidad de filtrado por trabajador y fecha.
5. Interfaz de Usuario (Vistas Blade Requeridas)
Menú Principal: Agregar un nuevo ítem de menú "Recursos Humanos" en la navegación del tenant.
Lista de Trabajadores: (workers/index.blade.php) - Vista de tabla con todos los trabajadores y acciones (Editar, Ver).
Formulario de Trabajador: (workers/form.blade.php) - Formulario de creación/edición. La vista de edición debe incluir la gestión de horarios.
Registro de Asistencia: (attendances/index.blade.php) - Vista con el historial de asistencias, con filtros por fecha y trabajador.
Historial de Pagos: (payments/index.blade.php) - Vista de tabla con todos los pagos registrados.
Formulario de Pago: (payments/form.blade.php) - Formulario para crear un nuevo pago.
6. Criterios de Aceptación (Definición de "Terminado")
✅ Se ha creado y registrado un nuevo módulo HumanResources en la aplicación.
✅ Un usuario puede crear, ver, actualizar y eliminar trabajadores desde la interfaz del tenant.
✅ Al editar un trabajador, sus horarios semanales son visibles y se pueden modificar.
✅ El sistema identifica y registra correctamente una tardanza al comparar la hora de marcaje con el horario del trabajador.
✅ Un usuario puede registrar un nuevo pago seleccionando a un trabajador específico y el pago queda asociado a él.
✅ Todas las nuevas vistas utilizan Blade y siguen el estilo visual de la aplicación existente.
