Este documento detalla la estructura, las columnas y las relaciones entre todas las tablas de la base de datos.

Tabla: app_modules

Almacena los módulos principales de la aplicación que se muestran en el menú.
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	int(10) unsigned	No	-	Clave Primaria, Autoincremental
value	varchar(255)	No	-	Valor único que identifica el módulo
description	varchar(255)	No	-	Descripción del módulo para mostrar
order_menu	int(11)	No	-	Orden en que aparece en el menú
created_at	timestamp	Sí	NULL	Fecha de creación
updated_at	timestamp	Sí	NULL	Fecha de última actualización

    Clave Primaria: id

    Índice Único: value

Tabla: card_brands

Catálogo de marcas de tarjetas (ej. Visa, Mastercard).
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	int(10) unsigned	No	-	Clave Primaria, Autoincremental
description	varchar(255)	No	-	Nombre de la marca de la tarjeta

    Clave Primaria: id

Tabla: clients

Registra la información de los clientes (inquilinos) del sistema.
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	int(10) unsigned	No	-	Clave Primaria, Autoincremental
hostname_id	bigint(20) unsigned	Sí	NULL	Clave Foránea a hostnames(id)
number	varchar(255)	No	-	Número de identificación (RUC/DNI)
name	varchar(255)	No	-	Nombre del cliente
email	varchar(255)	No	-	Correo electrónico del cliente
token	varchar(255)	No	-	Token único para el cliente
locked	tinyint(1)	No	0	Indica si el cliente está bloqueado
plan_id	int(10) unsigned	No	-	Clave Foránea a plans(id)
smtp_host	text	Sí	NULL	Host de correo del cliente
smtp_port	int(10) unsigned	No	0	Puerto de correo del cliente
...	...	...	...	Otras columnas de configuración
created_at	timestamp	Sí	NULL	Fecha de creación
updated_at	timestamp	Sí	NULL	Fecha de última actualización

    Clave Primaria: id

    Claves Foráneas:

        hostname_id → hostnames(id)

        plan_id → plans(id)

Tabla: client_payments

Registra los pagos realizados por los clientes.
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	int(10) unsigned	No	-	Clave Primaria, Autoincremental
client_id	int(10) unsigned	No	-	Clave Foránea a clients(id)
date_of_payment	date	No	-	Fecha del pago
payment_method_type_id	int(10) unsigned	No	-	Clave Foránea a payment_method_types(id)
has_card	tinyint(1)	No	0	Indica si el pago fue con tarjeta
card_brand_id	int(10) unsigned	Sí	NULL	Clave Foránea a card_brands(id)
reference	varchar(255)	Sí	NULL	Referencia del pago
payment	decimal(12,2)	No	-	Monto del pago
state	tinyint(1)	No	0	Estado del pago
created_at	timestamp	Sí	NULL	Fecha de creación
updated_at	timestamp	Sí	NULL	Fecha de última actualización

    Clave Primaria: id

    Claves Foráneas:

        client_id → clients(id)

        card_brand_id → card_brands(id)

        payment_method_type_id → payment_method_types(id)

Tabla: configurations

Configuraciones globales del sistema.
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	int(10) unsigned	No	-	Clave Primaria, Autoincremental
locked_admin	tinyint(1)	No	0	Bloquea el panel de administración
certificate	varchar(255)	Sí	NULL	Nombre del archivo de certificado
soap_send_id	char(2)	Sí	'01'	ID de envío SOAP
soap_type_id	char(2)	Sí	'01'	ID del tipo de SOAP
soap_username	varchar(255)	Sí	NULL	Usuario para el servicio SOAP
soap_password	varchar(255)	Sí	NULL	Contraseña para el servicio SOAP
soap_url	varchar(255)	Sí	NULL	URL del servicio SOAP
...	...	...	...	Otras configuraciones de API y personalización
created_at	timestamp	Sí	NULL	Fecha de creación
updated_at	timestamp	Sí	NULL	Fecha de última actualización

    Clave Primaria: id

Tabla: failed_jobs

Tabla estándar de Laravel para registrar trabajos en cola que han fallado.
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	bigint(20) unsigned	No	-	Clave Primaria, Autoincremental
connection	text	No	-	Conexión de la cola
queue	text	No	-	Nombre de la cola
payload	longtext	No	-	Datos del trabajo
exception	longtext	No	-	Mensaje de la excepción o error
failed_at	timestamp	No	CURRENT_TIMESTAMP	Fecha y hora de la falla

    Clave Primaria: id

Tabla: history_resources

Registra el historial de uso de recursos del servidor (CPU, memoria).
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	int(10) unsigned	No	-	Clave Primaria, Autoincremental
cpu_percent	varchar(255)	Sí	NULL	Porcentaje de uso de CPU
memory_total	varchar(255)	Sí	NULL	Memoria total
memory_free	varchar(255)	Sí	NULL	Memoria libre
memory_used	varchar(255)	Sí	NULL	Memoria en uso
created_at	timestamp	Sí	NULL	Fecha de creación
updated_at	timestamp	Sí	NULL	Fecha de última actualización

    Clave Primaria: id

Tabla: hostnames

Almacena los dominios (hostnames) asociados a cada cliente (tenant).
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	bigint(20) unsigned	No	-	Clave Primaria, Autoincremental
fqdn	varchar(255)	No	-	Dominio completo (ej. empresa.dominio.com)
redirect_to	varchar(255)	Sí	NULL	URL a la que redirigir
force_https	tinyint(1)	No	0	Forzar el uso de HTTPS
under_maintenance_since	timestamp	Sí	NULL	Fecha desde que está en mantenimiento
website_id	bigint(20) unsigned	Sí	NULL	Clave Foránea a websites(id)
created_at	timestamp	Sí	NULL	Fecha de creación
updated_at	timestamp	Sí	NULL	Fecha de última actualización
deleted_at	timestamp	Sí	NULL	Fecha de borrado lógico

    Clave Primaria: id

    Índice Único: fqdn

    Claves Foráneas:

        website_id → websites(id)

Tabla: jobs

Tabla estándar de Laravel para gestionar trabajos en cola pendientes de ejecución.
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	bigint(20) unsigned	No	-	Clave Primaria, Autoincremental
queue	varchar(255)	No	-	Nombre de la cola
payload	longtext	No	-	Datos del trabajo
attempts	tinyint(3) unsigned	No	-	Número de intentos de ejecución
reserved_at	int(10) unsigned	Sí	NULL	Marca de tiempo de reserva
available_at	int(10) unsigned	No	-	Marca de tiempo de disponibilidad
created_at	int(10) unsigned	No	-	Marca de tiempo de creación

    Clave Primaria: id

Tabla: massive_invoices

Utilizada para el registro y procesamiento masivo de facturas.
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	int(10) unsigned	No	-	Clave Primaria, Autoincremental
fecha_emision	date	No	-	Fecha de emisión del comprobante
ruc	varchar(500)	No	-	RUC del cliente receptor
total_venta	decimal(12,2)	No	'0.00'	Monto total de la venta
status	varchar(255)	No	'PENDIENTE'	Estado del procesamiento
external_id	varchar(255)	Sí	NULL	ID externo del comprobante generado
pdf_link	text	Sí	NULL	Enlace al PDF
xml_link	text	Sí	NULL	Enlace al XML
cdr_link	text	Sí	NULL	Enlace al CDR
...	...	...	...	Otras columnas detallando el comprobante
created_at	timestamp	Sí	NULL	Fecha de creación
updated_at	timestamp	Sí	NULL	Fecha de última actualización

    Clave Primaria: id

Tabla: migrations

Tabla estándar de Laravel para rastrear las migraciones de base de datos ejecutadas.
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	int(10) unsigned	No	-	Clave Primaria, Autoincremental
migration	varchar(255)	No	-	Nombre del archivo de migración
batch	int(11)	No	-	Número de lote de ejecución

    Clave Primaria: id

Tabla: modules

Catálogo de todos los módulos funcionales disponibles en el sistema.
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	int(10) unsigned	No	-	Clave Primaria, Autoincremental
value	varchar(255)	No	-	Identificador único del módulo
description	varchar(255)	No	-	Descripción del módulo
sort	int(11)	No	1	Orden de clasificación
created_at	timestamp	Sí	NULL	Fecha de creación
updated_at	timestamp	Sí	NULL	Fecha de última actualización

    Clave Primaria: id

Tabla: module_levels

Define los diferentes niveles o permisos dentro de un módulo.
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	int(10) unsigned	No	-	Clave Primaria, Autoincremental
value	varchar(255)	No	-	Identificador del nivel (ej. items.create)
description	varchar(255)	No	-	Descripción del nivel
module_id	int(10) unsigned	No	-	Clave Foránea a modules(id)
created_at	timestamp	Sí	NULL	Fecha de creación
updated_at	timestamp	Sí	NULL	Fecha de última actualización

    Clave Primaria: id

    Claves Foráneas:

        module_id → modules(id)

Tabla: module_level_client

Tabla pivote que asigna permisos (niveles de módulo) a cada cliente.
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	int(10) unsigned	No	-	Clave Primaria, Autoincremental
client_id	int(10) unsigned	No	-	Clave Foránea a clients(id)
module_id	int(10) unsigned	No	-	Clave Foránea a modules(id)
module_level_id	int(10) unsigned	No	-	Clave Foránea a module_levels(id)

    Clave Primaria: id

    Claves Foráneas:

        client_id → clients(id)

        module_id → modules(id)

        module_level_id → module_levels(id)

Tabla: multi_users

Gestiona el acceso de un usuario a múltiples cuentas de clientes (tenants).
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	int(10) unsigned	No	-	Clave Primaria, Autoincremental
origin_client_id	int(10) unsigned	No	-	ID del cliente de origen
destination_client_id	int(10) unsigned	No	-	ID del cliente de destino
origin_user_id	int(10) unsigned	No	-	ID del usuario de origen
destination_user_id	int(10) unsigned	No	-	ID del usuario de destino
email	varchar(255)	No	-	Email del usuario
user	json	Sí	NULL	Datos adicionales del usuario
created_at	timestamp	Sí	NULL	Fecha de creación
updated_at	timestamp	Sí	NULL	Fecha de última actualización

    Clave Primaria: id

Tabla: password_resets

Tabla estándar de Laravel para almacenar tokens de restablecimiento de contraseña.
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
email	varchar(255)	No	-	Email del usuario que solicita el reseteo
token	varchar(255)	No	-	Token de reseteo
created_at	timestamp	Sí	NULL	Fecha de creación del token

    Índice: email

Tabla: payment_method_types

Catálogo de métodos de pago (Efectivo, Tarjeta de crédito, etc.).
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	int(10) unsigned	No	-	Clave Primaria, Autoincremental
description	varchar(255)	No	-	Nombre del método de pago
has_card	tinyint(1)	No	0	Indica si requiere información de tarjeta

    Clave Primaria: id

Tabla: plans

Define los diferentes planes de suscripción para los clientes.
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	int(10) unsigned	No	-	Clave Primaria, Autoincremental
name	varchar(255)	No	-	Nombre del plan
pricing	double	No	-	Precio del plan
limit_users	bigint(20)	No	-	Límite de usuarios
limit_documents	bigint(20)	No	-	Límite de documentos
plan_documents	json	No	-	Documentos incluidos en el plan
locked	tinyint(1)	No	0	Indica si el plan está bloqueado
sales_limit	decimal(22,2)	No	'0.00'	Límite de ventas mensual
...	...	...	...	Otras columnas de límites
created_at	timestamp	Sí	NULL	Fecha de creación
updated_at	timestamp	Sí	NULL	Fecha de última actualización

    Clave Primaria: id

Tabla: plan_documents

Catálogo de los tipos de documentos que un plan puede incluir.
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	int(10) unsigned	No	-	Clave Primaria, Autoincremental
description	varchar(255)	No	-	Nombre del tipo de documento

    Clave Primaria: id

Tabla: restaurant_partners

Registra información sobre socios de restaurantes.
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	int(10) unsigned	No	-	Clave Primaria, Autoincremental
full_name	varchar(255)	No	-	Nombre completo del socio
email	varchar(255)	No	-	Email del socio (único)
gitlab_user	varchar(255)	No	-	Usuario de GitLab (único)
domain	varchar(255)	No	-	Dominio del socio (único)
department_id	char(2)	Sí	NULL	ID del departamento
zone	varchar(255)	Sí	NULL	Zona
status	tinyint(1)	No	0	Estado del socio
created_at	timestamp	Sí	NULL	Fecha de creación
updated_at	timestamp	Sí	NULL	Fecha de última actualización

    Clave Primaria: id

    Índices Únicos: email, gitlab_user, domain

Tabla: track_api_peru_services

Rastrea el uso de servicios de una API externa (posiblemente de consulta RUC/DNI en Perú).
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	int(10) unsigned	No	-	Clave Primaria, Autoincremental
service	int(10) unsigned	Sí	0	Tipo de servicio consultado
ruc	text	Sí	NULL	RUC de la empresa que consulta
client_id	int(10) unsigned	Sí	0	ID del cliente que realiza la consulta
date_of_issue	timestamp	Sí	NULL	Fecha de la consulta

    Clave Primaria: id

Tabla: users

Almacena los usuarios administradores del sistema principal.
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	int(10) unsigned	No	-	Clave Primaria, Autoincremental
name	varchar(255)	No	-	Nombre del usuario
email	varchar(255)	No	-	Correo electrónico (único)
email_verified_at	timestamp	Sí	NULL	Fecha de verificación de email
password	varchar(255)	No	-	Contraseña encriptada
api_token	varchar(255)	Sí	NULL	Token para acceso vía API (único)
remember_token	varchar(100)	Sí	NULL	Token para "recordar sesión"
created_at	timestamp	Sí	NULL	Fecha de creación
updated_at	timestamp	Sí	NULL	Fecha de última actualización
phone	varchar(255)	Sí	NULL	Teléfono del usuario

    Clave Primaria: id

    Índices Únicos: email, api_token

Tabla: websites

Tabla central del sistema multi-tenant, representa una instancia de un sitio/cliente.
Columna	Tipo de Dato	Nulo	Default	Comentarios/Restricciones
id	bigint(20) unsigned	No	-	Clave Primaria, Autoincremental
uuid	varchar(255)	No	-	Identificador universal único para el sitio
created_at	timestamp	Sí	NULL	Fecha de creación
updated_at	timestamp	Sí	NULL	Fecha de última actualización
deleted_at	timestamp	Sí	NULL	Fecha de borrado lógico
managed_by_database_connection	varchar(255)	Sí	NULL	Nombre de la conexión de la BD del tenant

    Clave Primaria: id

    Índice Único: uuid