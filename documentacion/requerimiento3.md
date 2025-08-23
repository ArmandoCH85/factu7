Desarrollo de Módulo de Gestión de Clientes y Leads en Laravel
1. Resumen del Requerimiento
El objetivo es implementar un sistema para gestionar Clientes y Leads de forma separada y con campos de datos extendidos. Toda la interfaz de usuario (vistas) debe ser creada exclusivamente con el motor de plantillas Blade. No se deben usar frameworks de frontend como Vue o React para la renderización.

2. Modelo de Datos (Migraciones y Modelos)
2.1. Tabla clients (o users)
Modifica la tabla existente de clientes/usuarios para incluir la siguiente información. Crea una nueva migración para añadir estas columnas.
Nuevos Campos:
social_links: de tipo JSON o TEXT. Permitirá almacenar múltiples URLs de redes sociales.
website_url: de tipo string, nulable. Para la página web del cliente.
2.2. Tabla leads
Crea un nuevo modelo Lead con su correspondiente migración para una nueva tabla leads.
Definición de la Tabla leads:
id: bigIncrements (Clave primaria).
name: string (Nombre del contacto).
email: string, único.
phone: string, nulable.
job_title: string, nulable (Puesto del lead).
source: string (Origen del lead: Meta, Facebook, Orgánico, Recomendación, etc.).
brand_name: string, nulable (Nombre de la marca/empresa del lead).
ticket_amount: decimal(10, 2), nulable (El costo de su producto o cotización).
status: string, con valor por defecto 'new' (Ej: new, contacted, qualified, lost).
timestamps(): created_at y updated_at.

3. Lógica del Backend (Controladores y Rutas)
3.1. Gestión de Clientes
Modifica el RegisterController (o el controlador de registro correspondiente) para que en el método create o store se validen y guarden los nuevos campos: social_links y website_url.
Actualiza el controlador de perfil de usuario para permitir que estos campos puedan ser editados después del registro.
3.2. Gestión de Leads
Crea un nuevo controlador LeadController usando php artisan make:controller LeadController --resource.
Implementa los métodos estándar del CRUD:
index(): Muestra una lista de todos los leads.
create(): Muestra el formulario para crear un nuevo lead.
store(): Valida y guarda el nuevo lead en la base de datos.
edit(Lead $lead): Muestra el formulario para editar un lead existente.
update(Request $request, Lead $lead): Valida y actualiza el lead en la base de datos.
destroy(Lead $lead): Elimina el lead.
3.3. Rutas (routes/web.php)
Asegúrate de que las rutas de registro de usuarios apunten a los métodos modificados.
Añade las rutas para el CRUD de Leads: Route::resource('leads', LeadController::class);

4. Interfaz de Usuario (Vistas Exclusivamente con Blade)
4.1. Vistas de Clientes
resources/views/auth/register.blade.php: Modifica este formulario para añadir los campos de entrada (<input>) para "Redes Sociales" y "Página Web".
resources/views/profile/edit.blade.php: Asegúrate de que estos nuevos campos también se puedan ver y editar en el perfil del cliente.
4.2. Vistas de Leads
Crea una nueva carpeta resources/views/leads/.
index.blade.php:
Debe mostrar una tabla con los leads.
Columnas sugeridas: Nombre, Email, Origen, Ticket, Estado, Acciones (Editar, Eliminar).
Incluye un botón "Crear Nuevo Lead" que lleve a la ruta leads.create.
create.blade.php:
Un formulario HTML para crear un nuevo lead.
Incluye campos para todos los atributos definidos en el modelo Lead.
Para el campo source (Origen), utiliza un elemento <select> con opciones predefinidas (ej: Meta, Facebook, Orgánico, Recomendación).
edit.blade.php:
Un formulario idéntico a create.blade.php pero pre-llenado con los datos del lead que se está editando.
El formulario debe enviar los datos a la ruta leads.update.
Por favor, implementa esta funcionalidad siguiendo las mejores prácticas de Laravel y asegurando que todo el código sea claro y mantenible.

