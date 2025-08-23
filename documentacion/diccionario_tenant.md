# Diccionario de Datos: `pro7-main`

Este documento detalla la estructura de la base de datos `pro7-main`, incluyendo todas sus tablas, columnas, tipos de datos y relaciones.

***

### Tabla: `app_modules`
Almacena los módulos principales de la aplicación que se muestran en el menú.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. Identificador único del módulo. |
| `value` | `varchar(255)` | No | | Valor o identificador único del módulo (ej: 'invoices'). |
| `description` | `varchar(255)` | No | | Nombre descriptivo del módulo para mostrar en la interfaz. |
| `order_menu` | `int(11)` | No | | Orden numérico para la clasificación en el menú. |
| `created_at` | `timestamp` | Sí | `NULL` | Fecha y hora de creación del registro. |
| `updated_at` | `timestamp` | Sí | `NULL` | Fecha y hora de la última actualización del registro. |

***

### Tabla: `card_brands`
Catalogo de marcas de tarjetas (ej: Visa, Mastercard).

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. Identificador único de la marca. |
| `description` | `varchar(255)` | No | | Nombre de la marca de la tarjeta. |

***

### Tabla: `clients`
Registra la información de los clientes (tenants) del sistema.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. Identificador único del cliente. |
| `hostname_id` | `bigint(20) unsigned` | Sí | `NULL` | **Clave Foránea** a `hostnames`. Asocia al cliente con un dominio. |
| `number` | `varchar(255)` | No | | RUC o número de identificación del cliente. |
| `name` | `varchar(255)` | No | | Nombre o razón social del cliente. |
| `email` | `varchar(255)` | No | | Correo electrónico principal del cliente. |
| `token` | `varchar(255)` | No | | Token de seguridad para el cliente. |
| `locked` | `tinyint(1)` | No | `0` | Indicador de bloqueo general de la cuenta. |
| `locked_users` | `tinyint(1)` | No | `0` | Indicador de bloqueo para la creación de nuevos usuarios. |
| `locked_tenant` | `tinyint(1)` | No | `0` | Indicador de bloqueo específico del tenant. |
| `locked_emission` | `tinyint(1)` | No | `0` | Indicador de bloqueo para la emisión de documentos. |
| `restrict_sales_limit` | `tinyint(1)` | No | `0` | Habilita la restricción de límite de ventas mensual. |
| `locked_create_establishments` | `tinyint(1)` | No | `0` | Indicador de bloqueo para la creación de nuevos establecimientos. |
| `plan_id` | `int(10) unsigned` | No | | **Clave Foránea** a `plans`. Plan asignado al cliente. |
| `enable_list_product` | `tinyint(1)` | No | `1` | Habilita el listado de precios de productos. |
| `smtp_host` | `text` | Sí | `NULL` | Host de correo del cliente para envíos SMTP. |
| `smtp_port` | `int(10) unsigned` | No | `0` | Puerto del servidor de correo del cliente. |
| `smtp_user` | `text` | Sí | `NULL` | Nombre de usuario para la autenticación SMTP. |
| `smtp_password` | `text` | Sí | `NULL` | Contraseña del usuario para la autenticación SMTP. |
| `smtp_encryption` | `text` | Sí | `NULL` | Tipo de cifrado de correo (ej: TLS, SSL). |
| `start_billing_cycle` | `date` | Sí | `NULL` | Fecha de inicio del ciclo de facturación. |
| `created_at` | `timestamp` | Sí | `NULL` | Fecha y hora de creación del registro. |
| `updated_at` | `timestamp` | Sí | `NULL` | Fecha y hora de la última actualización del registro. |

***

### Tabla: `client_payments`
Historial de pagos realizados por los clientes.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. Identificador único del pago. |
| `client_id` | `int(10) unsigned` | No | | **Clave Foránea** a `clients`. Cliente que realizó el pago. |
| `date_of_payment` | `date` | No | | Fecha en que se realizó el pago. |
| `payment_method_type_id` | `int(10) unsigned` | No | | **Clave Foránea** a `payment_method_types`. Método de pago utilizado. |
| `has_card` | `tinyint(1)` | No | `0` | Indica si el pago se realizó con tarjeta. |
| `card_brand_id` | `int(10) unsigned` | Sí | `NULL` | **Clave Foránea** a `card_brands`. Marca de la tarjeta, si aplica. |
| `reference` | `varchar(255)` | Sí | `NULL` | Código de referencia o número de operación. |
| `payment` | `decimal(12,2)` | No | | Monto del pago. |
| `state` | `tinyint(1)` | No | `0` | Estado del pago (ej: 0=Pendiente, 1=Completado). |
| `created_at` | `timestamp` | Sí | `NULL` | Fecha y hora de creación del registro. |
| `updated_at` | `timestamp` | Sí | `NULL` | Fecha y hora de la última actualización del registro. |

***

### Tabla: `configurations`
Configuraciones globales del sistema.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. Identificador único de la configuración. |
| `locked_admin` | `tinyint(1)` | No | `0` | Bloquea el acceso al panel de administración. |
| `certificate` | `varchar(255)` | Sí | `NULL` | Ruta o nombre del archivo de certificado digital. |
| `soap_send_id` | `char(2)` | Sí | `'01'` | Identificador del entorno de envío SOAP (ej: '01' para Beta, '02' para Producción). |
| `soap_type_id` | `char(2)` | Sí | `'01'` | Identificador del tipo de SOAP. |
| `soap_username` | `varchar(255)` | Sí | `NULL` | Usuario para la autenticación SOAP con SUNAT. |
| `soap_password` | `varchar(255)` | Sí | `NULL` | Contraseña para la autenticación SOAP con SUNAT. |
| `soap_url` | `varchar(255)` | Sí | `NULL` | URL del servicio web SOAP de SUNAT. |
| `token_public_culqui` | `text` | Sí | `NULL` | Token público de la pasarela de pago Culqui. |
| `token_private_culqui` | `text` | Sí | `NULL` | Token privado de la pasarela de pago Culqui. |
| `url_apiruc` | `text` | Sí | `NULL` | URL del servicio de consulta de RUC. |
| `token_apiruc` | `text` | Sí | `NULL` | Token para el servicio de consulta de RUC. |
| `enable_whatsapp` | `tinyint(1)` | Sí | `1` | Habilita o deshabilita la integración con WhatsApp. |

***

### Tabla: `hostnames`
Almacena los nombres de dominio (FQDN) asociados a cada tenant.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `bigint(20) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. Identificador único del hostname. |
| `fqdn` | `varchar(255)` | No | | Nombre de dominio completo (ej: `empresa.dominio.com`). |
| `redirect_to` | `varchar(255)` | Sí | `NULL` | URL a la que redirigir si es necesario. |
| `force_https` | `tinyint(1)` | No | `0` | Forza el uso de HTTPS para este dominio. |
| `under_maintenance_since` | `timestamp` | Sí | `NULL` | Fecha desde la cual el sitio está en mantenimiento. |
| `website_id` | `bigint(20) unsigned` | Sí | `NULL` | **Clave Foránea** a `websites`. Asocia el dominio a un sitio web. |
| `deleted_at` | `timestamp` | Sí | `NULL` | Fecha de eliminación lógica del registro (soft delete). |

***

### Tabla: `massive_invoices`
Tabla para el procesamiento masivo de facturas a partir de datos precargados.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. Identificador único del registro de factura. |
| `fecha_emision` | `date` | No | | Fecha de emisión del comprobante. |
| `fecha_vencimiento` | `date` | Sí | `NULL` | Fecha de vencimiento del comprobante. |
| `ruc_emisor` | `varchar(500)` | Sí | `NULL` | RUC de la empresa emisora. |
| `tipo_comprobante` | `varchar(255)` | No | | Tipo de comprobante (ej: '01' para Factura). |
| `serie_comprobante` | `varchar(255)` | No | | Serie del comprobante (ej: 'F001'). |
| `ruc` | `varchar(500)` | No | | RUC del cliente receptor. |
| `correo` | `varchar(255)` | Sí | `NULL` | Correo del cliente para enviar el comprobante. |
| `moneda` | `varchar(3)` | No | | Código de la moneda (ej: 'PEN', 'USD'). |
| `forma_pago` | `varchar(255)` | No | | Forma de pago (ej: 'Contado', 'Credito'). |
| `precio` | `decimal(12,2)` | No | | Precio unitario del producto o servicio. |
| `status` | `varchar(255)` | No | `'PENDIENTE'` | Estado del procesamiento de la factura (ej: 'PENDIENTE', 'PROCESADO'). |
| `external_id` | `varchar(255)` | Sí | `NULL` | ID externo del documento una vez generado. |
| `pdf_link` | `text` | Sí | `NULL` | Enlace al archivo PDF del comprobante. |
| `xml_link` | `text` | Sí | `NULL` | Enlace al archivo XML del comprobante. |
| `cdr_link` | `text` | Sí | `NULL` | Enlace al archivo CDR (Constancia de Recepción) de SUNAT. |
| `estado_sunat` | `varchar(255)` | Sí | `NULL` | Estado del comprobante en SUNAT (ej: 'ACEPTADO', 'RECHAZADO'). |
| `total_venta` | `decimal(12,2)` | No | `0.00` | Monto total de la venta. |

***

### Tabla: `modules`
Catálogo de todos los módulos disponibles en el sistema que pueden ser asignados a un plan o cliente.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. Identificador único del módulo. |
| `value` | `varchar(255)` | No | | Identificador único del módulo (ej: 'documents'). |
| `description` | `varchar(255)` | No | | Nombre descriptivo del módulo. |
| `sort` | `int(11)` | No | `1` | Orden numérico para clasificación. |

***

### Tabla: `plans`
Define los diferentes planes de suscripción que los clientes pueden contratar.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. Identificador único del plan. |
| `name` | `varchar(255)` | No | | Nombre del plan (ej: 'Básico', 'Premium'). |
| `pricing` | `double` | No | | Precio mensual del plan. |
| `limit_users` | `bigint(20)` | No | | Número máximo de usuarios permitidos. |
| `limit_documents` | `bigint(20)` | No | | Número máximo de documentos electrónicos permitidos por mes. |
| `sales_limit` | `decimal(22,2)` | No | `0.00` | Límite de ventas mensual en monto. |
| `sales_unlimited` | `tinyint(1)` | No | `1` | Indica si el plan tiene ventas ilimitadas. |
| `establishments_limit` | `bigint(20)` | No | `0` | Número máximo de establecimientos permitidos. |
| `establishments_unlimited` | `tinyint(1)` | No | `1` | Indica si el plan permite establecimientos ilimitados. |

***

### Tabla: `users`
Almacena las credenciales y datos de los usuarios que acceden al sistema (tanto administradores como usuarios de tenants).

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. Identificador único del usuario. |
| `name` | `varchar(255)` | No | | Nombre completo del usuario. |
| `email` | `varchar(255)` | No | | Correo electrónico del usuario (usado para el login). |
| `password` | `varchar(255)` | No | | Contraseña cifrada del usuario. |
| `api_token` | `varchar(255)` | Sí | `NULL` | Token para la autenticación vía API. |
| `phone` | `varchar(255)` | Sí | `NULL` | Número de teléfono del usuario. |

***

### Tablas del Sistema y de Soporte
* **`failed_jobs`**: Registra los trabajos en cola que han fallado.
* **`history_resources`**: Guarda un historial del uso de recursos del servidor (CPU, memoria).
* **`jobs`**: Gestiona la cola de trabajos (jobs) que se ejecutan en segundo plano.
* **`migrations`**: Controla las migraciones de la base de datos que se han ejecutado.
* **`module_levels`**: Define los subniveles o permisos dentro de un módulo principal.
* **`module_level_client`**: Tabla pivote que asigna módulos y niveles a los clientes.
* **`multi_users`**: Gestiona el acceso de un mismo usuario a múltiples cuentas de cliente.
* **`password_resets`**: Almacena tokens para el proceso de restablecimiento de contraseñas.
* **`payment_method_types`**: Catálogo de métodos de pago (ej: 'Efectivo', 'Tarjeta de crédito').
* **`plan_documents`**: Catálogo de los tipos de documentos que un plan puede incluir.
* **`restaurant_partners`**: Almacena información sobre socios del sector restaurantero.
* **`track_api_peru_services`**: Rastrea el uso de servicios de API externas (ej: consulta RUC/DNI).
* **`websites`**: Define los "sitios web" lógicos a los que se asocian los hostnames.