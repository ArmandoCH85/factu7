# Diccionario de Datos Completo: `tenancy_1043361594`

Este documento detalla la estructura completa de la base de datos de un tenant. Contiene toda la información operativa, transaccional, de configuración, y catálogos específicos para una empresa cliente del sistema.

***

### Tabla: `accounting_ledger`
Almacena los reportes del libro mayor contable, totalizando débitos y créditos por mes.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. Identificador único del registro. |
| `month` | `smallint(5) unsigned` | Sí | `0` | Número de mes. |
| `year` | `mediumint(8) unsigned` | Sí | `0` | Número de año. |
| `date_of_report` | `date` | Sí | `NULL` | Fecha del reporte. |
| `code_account` | `text` | No | | Código del plan de cuenta. |
| `name` | `longtext` | No | | Nombre de la cuenta. |
| `last_month_total`| `double(12,2)` | No | `0.00` | Saldo del mes anterior. |
| `credits` | `double(12,2)` | No | `0.00` | Créditos en el mes. |
| `debs` | `double(12,2)` | No | `0.00` | Débitos en el mes. |
| `final_total` | `double(12,2)` | No | `0.00` | Saldo final del mes. |
| `serialize_data`| `longtext` | No | | Datos brutos serializados. |
| `created_at` | `timestamp` | Sí | `NULL` | Fecha de creación. |
| `updated_at` | `timestamp` | Sí | `NULL` | Fecha de actualización. |

***

### Tabla: `app_configurations`
Configuraciones de la apariencia y comportamiento de la interfaz de usuario de la aplicación.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. |
| `show_image_item`| `tinyint(1)` | No | `1` | Muestra la imagen del producto. |
| `print_format_pdf`| `varchar(255)` | No | `ticket` | Formato de impresión PDF (ticket, A4, etc.). |
| `card_color` | `varchar(255)` | No | `multicolored`| Color de las tarjetas en la interfaz. |
| `theme_color` | `varchar(255)` | No | `blue` | Color del tema principal de la aplicación. |
| `app_mode` | `varchar(255)` | No | `default` | Modo de la aplicación (ej: 'default', 'restaurant'). |

***

### Tabla: `cash`
Registra la apertura, cierre y movimientos de la caja chica (POS).

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. Identificador único de la caja. |
| `user_id` | `int(10) unsigned` | No | | **Clave Foránea** a `users`. Usuario que gestiona la caja. |
| `date_opening` | `date` | No | | Fecha de apertura. |
| `time_opening` | `time` | No | | Hora de apertura. |
| `date_closed` | `date` | Sí | `NULL` | Fecha de cierre. |
| `time_closed` | `time` | Sí | `NULL` | Hora de cierre. |
| `beginning_balance`| `decimal(12,4)` | No | `0.0000` | Saldo inicial. |
| `final_balance` | `decimal(12,4)` | No | `0.0000` | Saldo final calculado. |
| `income` | `decimal(12,4)` | No | `0.0000` | Ingresos totales registrados en esta caja. |
| `state` | `tinyint(1)` | No | `0` | Estado de la caja (0: Abierta, 1: Cerrada). |
| `reference_number`| `varchar(20)` | Sí | `NULL` | Número de referencia de la caja. |
| `apply_restaurant`| `tinyint(1)` | No | `0` | Indica si la caja aplica para el módulo de restaurante. |

***

### Tabla: `companies`
Almacena los datos fiscales y de configuración de la empresa (tenant).

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. |
| `number` | `varchar(255)` | No | | RUC de la empresa. |
| `name` | `varchar(255)` | No | | Razón Social de la empresa. |
| `soap_type_id` | `char(2)` | No | | **Clave Foránea** a `soap_types`. Ambiente SUNAT (01: Beta, 02: Producción). |
| `soap_username` | `varchar(255)` | Sí | `NULL` | Usuario SOL de SUNAT. |
| `soap_password` | `varchar(255)` | Sí | `NULL` | Clave SOL de SUNAT. |
| `certificate` | `varchar(255)` | Sí | `NULL` | Nombre del archivo de certificado digital. |
| `certificate_due` | `date` | Sí | `NULL` | Fecha de vencimiento del certificado. |
| `logo` | `varchar(255)` | Sí | `NULL` | Nombre del archivo del logo para documentos. |
| `detraction_account`| `varchar(255)` | Sí | `NULL` | Cuenta de detracción del Banco de la Nación. |
| `operation_amazonia`| `tinyint(1)` | No | `0` | Indica si la empresa tiene operaciones en la Amazonía. |
| `cod_digemid` | `text` | Sí | `NULL` | Código de establecimiento DIGEMID para farmacias. |

***

### Tabla: `configurations`
Contiene la configuración global y parámetros operativos más importantes del sistema.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. |
| `send_auto` | `tinyint(1)` | No | | Habilita el envío automático de comprobantes a SUNAT. |
| `stock` | `tinyint(1)` | No | `1` | Habilita o deshabilita el control de stock. |
| `limit_documents` | `bigint(20)` | No | `0` | Límite de documentos que puede emitir el tenant según su plan. |
| `phone_whatsapp` | `varchar(255)` | Sí | `NULL` | Número de WhatsApp para envíos. |
| `decimal_quantity`| `tinyint(4)` | No | `2` | Número de decimales permitidos para cantidades. |
| `amount_plastic_bag_taxes`| `decimal(6,2)` | No | `0.10` | Monto del Impuesto a la Bolsa Plástica (ICBPER). |
| `affectation_igv_type_id` | `varchar(255)` | No | `10` | Tipo de afectación de IGV por defecto para nuevos productos. |
| `terms_condition` | `text` | Sí | `NULL` | Términos y condiciones que aparecen en los comprobantes. |
| `is_pharmacy` | `tinyint(1)` | No | `0` | Activa funcionalidades específicas de farmacia. |
| `enabled_point_system` | `tinyint(1)` | No | `0` | Habilita el sistema de acumulación de puntos por compras. |

***

### Tabla: `documents`
Almacena todos los comprobantes de pago electrónico (CPE), como facturas, boletas, y notas.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. |
| `user_id` | `int(10) unsigned` | No | | **Clave Foránea** a `users`. Usuario creador. |
| `external_id` | `char(36)` | No | | Identificador único universal (UUID). |
| `establishment_id` | `int(10) unsigned` | No | | **Clave Foránea** a `establishments`. |
| `document_type_id` | `varchar(255)` | No | | **Clave Foránea** a `cat_document_types` (ej: '01' Factura). |
| `series` | `char(4)` | No | | Serie del documento (ej: 'F001'). |
| `number` | `int(11)` | No | | Número correlativo. |
| `date_of_issue` | `date` | No | | Fecha de emisión. |
| `customer_id` | `int(10) unsigned` | No | | **Clave Foránea** a `persons`. Cliente. |
| `currency_type_id` | `varchar(255)` | No | | **Clave Foránea** a `cat_currency_types`. Moneda. |
| `total` | `decimal(12,2)` | No | | Monto total del comprobante. |
| `state_type_id` | `char(2)` | No | | **Clave Foránea** a `state_types`. Estado (Registrado, Aceptado, etc.). |
| `filename` | `varchar(255)` | Sí | `NULL` | Nombre del archivo generado (XML, PDF, CDR). |
| `hash` | `varchar(255)` | Sí | `NULL` | Hash del XML, generado por SUNAT. |
| `soap_shipping_response` | `json` | Sí | `NULL` | Respuesta del servidor de SUNAT al enviar el documento. |

***

### Tabla: `document_items`
Detalle de los productos o servicios incluidos en un comprobante de la tabla `documents`.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. |
| `document_id` | `int(10) unsigned` | No | | **Clave Foránea** a `documents`. |
| `item_id` | `int(10) unsigned` | No | | **Clave Foránea** a `items`. |
| `item` | `json` | No | | Objeto JSON con los datos del producto al momento de la venta. |
| `quantity` | `decimal(12,4)` | No | | Cantidad del producto. |
| `unit_value` | `decimal(16,6)` | No | | Valor unitario sin impuestos. |
| `total_igv` | `decimal(12,2)` | No | | Monto total de IGV para esta línea. |
| `total` | `decimal(12,2)` | No | | Monto total de la línea (cantidad * precio unitario). |
| `warehouse_id` | `int(10) unsigned` | Sí | `NULL` | **Clave Foránea** a `warehouses`. Almacén de origen. |

***

### Tabla: `establishments`
Sucursales o locales de la empresa.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. |
| `description` | `varchar(255)` | No | | Nombre del establecimiento. |
| `country_id` | `char(2)` | No | | **Clave Foránea** a `countries`. |
| `department_id` | `char(2)` | No | | **Clave Foránea** a `departments`. |
| `province_id` | `char(4)` | No | | **Clave Foránea** a `provinces`. |
| `district_id` | `char(6)` | No | | **Clave Foránea** a `districts`. |
| `address` | `varchar(255)` | No | | Dirección del establecimiento. |
| `email` | `varchar(255)` | Sí | `NULL` | Correo electrónico del establecimiento. |
| `telephone` | `varchar(255)` | No | | Teléfono del establecimiento. |
| `code` | `varchar(255)` | No | | Código de anexo SUNAT para el establecimiento. |

***

### Tabla: `items`
Catálogo de productos y servicios de la empresa.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. |
| `name` | `varchar(600)` | Sí | `NULL` | Nombre principal del ítem. |
| `description` | `varchar(600)` | Sí | `NULL` | Descripción del ítem. |
| `item_type_id` | `char(2)` | No | | **Clave Foránea** a `item_types` ('01' Producto, '02' Servicio). |
| `internal_id` | `varchar(30)` | Sí | `NULL` | Código interno del producto (SKU). |
| `unit_type_id` | `varchar(255)` | No | | **Clave Foránea** a `cat_unit_types` (Unidad, Kilo, etc.). |
| `currency_type_id`| `varchar(255)` | No | | **Clave Foránea** a `cat_currency_types`. Moneda del precio. |
| `sale_unit_price` | `decimal(16,6)`| No | | Precio de venta unitario. |
| `purchase_unit_price`| `decimal(16,6)`| No | `0.000000` | Precio de compra unitario. |
| `has_igv` | `tinyint(1)` | No | `1` | Indica si el precio de venta incluye IGV. |
| `stock` | `decimal(16,4)`| No | `0.0000` | Stock total del producto. |
| `stock_min` | `decimal(12,2)`| No | `0.00` | Stock mínimo deseado. |
| `lots_enabled` | `tinyint(1)` | No | `0` | Habilita el manejo de lotes. |
| `series_enabled` | `tinyint(1)` | No | `0` | Habilita el manejo de series. |
| `category_id` | `int(10) unsigned` | Sí | `NULL` | **Clave Foránea** a `categories`. |
| `brand_id` | `int(10) unsigned` | Sí | `NULL` | **Clave Foránea** a `brands`. |

***

### Tabla: `persons`
Almacena la información de clientes y proveedores.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. |
| `type` | `enum('customers','suppliers')`| No | | Define si es un cliente o proveedor. |
| `identity_document_type_id`| `varchar(255)` | No | | **Clave Foránea** a `cat_identity_document_types` (RUC, DNI). |
| `number` | `varchar(255)` | No | | Número del documento de identidad. |
| `name` | `varchar(255)` | No | | Nombre o Razón Social. |
| `trade_name` | `varchar(255)` | Sí | `NULL` | Nombre Comercial. |
| `address` | `varchar(255)` | Sí | `NULL` | Dirección fiscal. |
| `email` | `varchar(255)` | Sí | `NULL` | Correo electrónico de contacto. |
| `telephone` | `varchar(255)` | Sí | `NULL` | Teléfono de contacto. |
| `enabled` | `tinyint(1)` | No | `1` | Indica si el registro está activo. |
| `parent_id` | `int(10) unsigned` | Sí | `0` | Se relaciona a sí mismo para clientes principales y sucursales. |

***

### Tabla: `purchases`
Registros de compras a proveedores.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. |
| `user_id` | `int(10) unsigned` | No | | **Clave Foránea** a `users`. Usuario que registra. |
| `document_type_id` | `varchar(255)` | No | | **Clave Foránea** a `cat_document_types`. Tipo de documento del proveedor. |
| `series` / `number` | `char(4)` / `int(11)` | No | | Serie y número del documento del proveedor. |
| `date_of_issue` | `date` | No | | Fecha de emisión del documento de compra. |
| `supplier_id` | `int(10) unsigned` | No | | **Clave Foránea** a `persons`. Proveedor. |
| `total` | `decimal(12,2)` | No | | Monto total de la compra. |
| `state_type_id` | `char(2)` | No | | **Clave Foránea** a `state_types`. Estado del registro. |

***

### Tabla: `sale_notes`
Notas de venta, documentos internos no fiscales.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. |
| `user_id` | `int(10) unsigned` | No | | **Clave Foránea** a `users`. |
| `external_id` | `char(36)` | No | | Identificador único universal (UUID). |
| `establishment_id` | `int(10) unsigned` | No | | **Clave Foránea** a `establishments`. |
| `series` / `number` | `varchar(255)` / `int(11)`| Sí | `NULL` | Serie y correlativo de la nota de venta. |
| `date_of_issue` | `date` | No | | Fecha de emisión. |
| `customer_id` | `int(10) unsigned` | No | | **Clave Foránea** a `persons`. Cliente. |
| `total` | `decimal(12,2)` | No | | Monto total de la nota. |
| `document_id` | `int(10) unsigned` | Sí | `NULL` | ID del CPE si se generó a partir de esta nota. |
| `changed` | `tinyint(1)` | No | `0` | Indica si ya ha sido utilizada para generar un CPE. |

***

### Tabla: `users`
Usuarios que acceden al sistema del tenant.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. |
| `name` | `varchar(255)` | No | | Nombre completo del usuario. |
| `email` | `varchar(255)` | No | | Correo electrónico (login). |
| `password` | `varchar(255)` | No | | Contraseña cifrada. |
| `api_token` | `varchar(255)` | Sí | `NULL` | Token para autenticación vía API. |
| `establishment_id`| `int(10) unsigned` | Sí | `NULL` | **Clave Foránea** a `establishments`. Establecimiento por defecto. |
| `type` | `enum('admin','seller')`| No | | Rol del usuario. |
| `active` | `tinyint(1)` | No | `1` | Indica si el usuario está activo. |
| `series_id` | `int(10) unsigned` | Sí | `NULL` | **Clave Foránea** a `series`. Serie por defecto para el usuario. |

***

### Tabla: `warehouses`
Almacenes físicos o lógicos de la empresa.

| Nombre de Columna | Tipo de Dato | Nulo | Por Defecto | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `int(10) unsigned` | No | `AUTO_INCREMENT` | **Clave Primaria**. |
| `establishment_id`| `int(10) unsigned` | No | | **Clave Foránea** a `establishments`. Establecimiento al que pertenece. |
| `description` | `varchar(255)` | No | | Nombre del almacén. |

***

### Catálogos y Tablas del Sistema (Selección)

A continuación, una lista y descripción de otras tablas relevantes:

* **`cat_affectation_igv_types`**: Tipos de afectación de IGV (Gravado, Exonerado, etc.).
* **`cat_currency_types`**: Tipos de moneda (Soles, Dólares).
* **`cat_document_types`**: Tipos de comprobante (Factura, Boleta, etc.).
* **`cat_identity_document_types`**: Tipos de documento de identidad (RUC, DNI, etc.).
* **`cat_payment_method_types`**: Tipos de método de pago (Contado, Crédito).
* **`cat_unit_types`**: Unidades de medida (Unidad, Kilo, etc.).
* **`contracts`**: Contratos con clientes.
* **`dispatches`**: Guías de remisión electrónicas.
* **`expenses`**: Registro de gastos.
* **`hotel_*`**: Conjunto de tablas (`hotel_rooms`, `hotel_rents`, etc.) para el módulo de hotelería.
* **`inventory_kardex`**: Registro detallado de entradas y salidas de stock.
* **`item_lots`**: Gestión de lotes de productos.
* **`item_warehouse`**: Stock de un producto en un almacén específico.
* **`migrations`**: Control de las migraciones de la base de datos.
* **`modules`**: Módulos del sistema a los que los usuarios pueden tener acceso.
* **`notes`**: Notas de crédito y débito.
* **`order_notes`**: Pedidos o notas de pedido.
* **`payment_method_types`**: Métodos de pago (Efectivo, Tarjeta, Depósito, etc.).
* **`quotations`**: Cotizaciones enviadas a clientes.
* **`series`**: Series y correlativos para cada tipo de documento.
* **`summaries`**: Resúmenes diarios de boletas para envío a SUNAT.
* **`technical_services`**: Módulo de servicio técnico.
* **`voided`**: Comunicaciones de baja de documentos a SUNAT.

(Este diccionario es un resumen de las tablas más importantes. La base de datos completa contiene más de 250 tablas, incluyendo todas las de catálogos y módulos específicos.)