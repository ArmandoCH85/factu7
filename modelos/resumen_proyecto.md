# Resumen del Proyecto - Facturador PRO 7

## Resumen General

**Facturador PRO 7** es un sistema integral de facturación electrónica desarrollado en **Laravel 5.7** con arquitectura **multi-tenant** y **modular**. El sistema está diseñado para empresas que requieren emitir comprobantes de pago electrónicos cumpliendo con las normativas de SUNAT (Perú).

### Stack Tecnológico
- **Backend**: Laravel 5.7 (PHP 7.1.3+)
- **Frontend**: Vue.js, Bootstrap
- **Base de Datos**: MySQL
- **Arquitectura**: Multi-tenant con módulos independientes
- **Patrón**: MVC (Model-View-Controller)
- **Autenticación**: Laravel Auth con API tokens

### Características Principales
- Sistema multi-tenant (múltiples clientes en una sola instalación)
- Arquitectura modular con 40+ módulos especializados
- Facturación electrónica compatible con SUNAT
- API REST para integración externa
- Aplicación móvil (MobileApp)
- Sistema POS integrado
- Gestión de inventarios
- Reportes avanzados
- Integración con servicios de terceros (WhatsApp, MercadoPago, etc.)

## Análisis de Vistas (Endpoints/Componentes de UI)

### Vistas Principales del Sistema

#### **Dashboard**
- **Propósito**: Panel principal con métricas y resumen de actividad
- **Datos que recibe**: Filtros de fecha, establecimiento
- **Datos que presenta**: Ventas, documentos emitidos, gráficos de rendimiento

#### **Gestión de Documentos**
- **Ruta**: `/documents`
- **Propósito**: Creación y gestión de comprobantes de pago (facturas, boletas, notas)
- **Datos que recibe**: Información del cliente, productos, impuestos, descuentos
- **Datos que presenta**: Lista de documentos, estados de envío a SUNAT, PDFs

#### **Gestión de Productos/Items**
- **Ruta**: `/items`
- **Propósito**: Administración del catálogo de productos y servicios
- **Datos que recibe**: Descripción, precios, códigos, categorías, stock
- **Datos que presenta**: Lista de productos, códigos de barras, precios

#### **Gestión de Clientes/Proveedores**
- **Ruta**: `/persons/{type}` (customers/suppliers)
- **Propósito**: Administración de clientes y proveedores
- **Datos que recibe**: Datos de identificación, dirección, contacto
- **Datos que presenta**: Lista de personas, datos de contacto, historial

#### **Punto de Venta (POS)**
- **Ruta**: Módulo POS
- **Propósito**: Interfaz de venta rápida para comercios
- **Datos que recibe**: Productos seleccionados, forma de pago
- **Datos que presenta**: Carrito de compras, total, opciones de pago

#### **Compras**
- **Ruta**: `/purchases`
- **Propósito**: Registro de compras y gastos
- **Datos que recibe**: Proveedor, productos, documentos de respaldo
- **Datos que presenta**: Lista de compras, documentos adjuntos

#### **Cotizaciones**
- **Ruta**: `/quotations`
- **Propósito**: Generación de cotizaciones para clientes
- **Datos que recibe**: Cliente, productos, condiciones comerciales
- **Datos que presenta**: Cotizaciones, conversión a documentos

#### **Notas de Venta**
- **Ruta**: `/sale-notes`
- **Propósito**: Registro de ventas sin valor fiscal
- **Datos que recibe**: Cliente, productos vendidos
- **Datos que presenta**: Notas de venta, conversión a comprobantes

#### **Inventario**
- **Ruta**: Módulo Inventory
- **Propósito**: Control de stock y movimientos de inventario
- **Datos que recibe**: Movimientos de entrada/salida, transferencias
- **Datos que presenta**: Stock actual, kardex, reportes de inventario

#### **Reportes**
- **Ruta**: Módulo Report
- **Propósito**: Generación de reportes financieros y operativos
- **Datos que recibe**: Filtros de fecha, tipo de reporte, parámetros
- **Datos que presenta**: Reportes en PDF/Excel, gráficos, estadísticas

#### **Configuración de Empresa**
- **Ruta**: `/companies`
- **Propósito**: Configuración de datos de la empresa emisora
- **Datos que recibe**: RUC, razón social, certificados digitales
- **Datos que presenta**: Datos de empresa, configuración SUNAT

#### **Gestión de Usuarios**
- **Ruta**: `/users`
- **Propósito**: Administración de usuarios del sistema
- **Datos que recibe**: Datos personales, permisos, establecimiento
- **Datos que presenta**: Lista de usuarios, roles, permisos

#### **Establecimientos**
- **Ruta**: `/establishments`
- **Propósito**: Gestión de sucursales o puntos de venta
- **Datos que recibe**: Dirección, código SUNAT, series
- **Datos que presenta**: Lista de establecimientos, series asignadas

### API Endpoints

#### **API de Documentos**
- **POST** `/api/documents` - Crear documento
- **GET** `/api/documents/lists` - Listar documentos
- **POST** `/api/documents/send` - Enviar a SUNAT

#### **API de Servicios**
- **GET** `/api/services/ruc/{number}` - Consultar RUC
- **GET** `/api/services/dni/{number}` - Consultar DNI
- **POST** `/api/services/exchange_rate` - Tipo de cambio

#### **API Mobile**
- Endpoints especializados para la aplicación móvil
- Autenticación por tokens
- Respuestas optimizadas para dispositivos móviles

## Análisis de Modelos (Entidades de Datos)

### Modelos Principales del Sistema

#### **Document (Documentos)**
- **Propósito**: Representa comprobantes de pago electrónicos
- **Atributos principales**:
  - `id` (INT, PK) - Identificador único
  - `external_id` (UUID) - ID externo para referencias
  - `user_id` (INT, FK) - Usuario que creó el documento
  - `establishment_id` (INT, FK) - Establecimiento emisor
  - `customer_id` (INT, FK) - Cliente receptor
  - `document_type_id` (VARCHAR) - Tipo de documento (01=Factura, 03=Boleta)
  - `series` (CHAR(4)) - Serie del documento
  - `number` (INT) - Número correlativo
  - `date_of_issue` (DATE) - Fecha de emisión
  - `currency_type_id` (VARCHAR) - Moneda
  - `total` (DECIMAL) - Total del documento
  - `state_type_id` (CHAR(2)) - Estado del documento
- **Validaciones**: Campos obligatorios, formato de series, numeración correlativa
- **Relaciones**: Pertenece a User, Customer, Establishment; tiene muchos DocumentItems

#### **Item (Productos/Servicios)**
- **Propósito**: Catálogo de productos y servicios
- **Atributos principales**:
  - `id` (INT, PK) - Identificador único
  - `description` (VARCHAR) - Descripción del producto
  - `name` (VARCHAR) - Nombre comercial
  - `internal_id` (VARCHAR) - Código interno
  - `item_code` (VARCHAR) - Código de barras
  - `unit_type_id` (VARCHAR, FK) - Unidad de medida
  - `sale_unit_price` (DECIMAL) - Precio de venta
  - `purchase_unit_price` (DECIMAL) - Precio de compra
  - `stock` (DECIMAL) - Stock actual
  - `stock_min` (DECIMAL) - Stock mínimo
  - `active` (BOOLEAN) - Estado activo/inactivo
- **Validaciones**: Precios positivos, códigos únicos, stock no negativo
- **Relaciones**: Pertenece a Category, Brand; tiene muchos DocumentItems

#### **Customer/Person (Clientes/Proveedores)**
- **Propósito**: Gestión de clientes y proveedores
- **Atributos principales**:
  - `id` (INT, PK) - Identificador único
  - `type` (ENUM) - Tipo: customers/suppliers
  - `identity_document_type_id` (VARCHAR, FK) - Tipo de documento
  - `number` (VARCHAR) - Número de documento
  - `name` (VARCHAR) - Nombre/Razón social
  - `trade_name` (VARCHAR) - Nombre comercial
  - `address` (VARCHAR) - Dirección
  - `email` (VARCHAR) - Correo electrónico
  - `telephone` (VARCHAR) - Teléfono
- **Validaciones**: Documentos válidos, email formato correcto
- **Relaciones**: Tiene muchos Documents, pertenece a ubicaciones geográficas

#### **Company (Empresa)**
- **Propósito**: Datos de la empresa emisora
- **Atributos principales**:
  - `id` (INT, PK) - Identificador único
  - `identity_document_type_id` (VARCHAR, FK) - Tipo de documento
  - `number` (VARCHAR) - RUC de la empresa
  - `name` (VARCHAR) - Razón social
  - `trade_name` (VARCHAR) - Nombre comercial
  - `certificate` (VARCHAR) - Certificado digital
  - `soap_username` (VARCHAR) - Usuario SUNAT
  - `soap_password` (VARCHAR) - Contraseña SUNAT
- **Validaciones**: RUC válido, certificado requerido para producción
- **Relaciones**: Tiene muchos Establishments

#### **User (Usuarios)**
- **Propósito**: Usuarios del sistema
- **Atributos principales**:
  - `id` (INT, PK) - Identificador único
  - `name` (VARCHAR) - Nombre completo
  - `email` (VARCHAR, UNIQUE) - Correo electrónico
  - `password` (VARCHAR) - Contraseña encriptada
  - `type` (ENUM) - Tipo: admin/seller/integrator
  - `establishment_id` (INT, FK) - Establecimiento asignado
  - `locked` (BOOLEAN) - Usuario bloqueado
  - `api_token` (VARCHAR) - Token para API
- **Validaciones**: Email único, contraseña encriptada
- **Relaciones**: Pertenece a Establishment, tiene muchos Documents

#### **DocumentItem (Items de Documento)**
- **Propósito**: Líneas de detalle de los documentos
- **Atributos principales**:
  - `id` (INT, PK) - Identificador único
  - `document_id` (INT, FK) - Documento padre
  - `item_id` (INT, FK) - Producto/servicio
  - `quantity` (DECIMAL) - Cantidad
  - `unit_value` (DECIMAL) - Valor unitario
  - `unit_price` (DECIMAL) - Precio unitario
  - `total` (DECIMAL) - Total de la línea
  - `total_igv` (DECIMAL) - IGV de la línea
- **Validaciones**: Cantidades positivas, cálculos correctos
- **Relaciones**: Pertenece a Document e Item

### Modelos de Catálogos

#### **Catálogos SUNAT**
- `DocumentType` - Tipos de documento
- `CurrencyType` - Tipos de moneda
- `UnitType` - Unidades de medida
- `IdentityDocumentType` - Tipos de documento de identidad
- `AffectationIgvType` - Tipos de afectación IGV

## Análisis de Clases y Lógica de Negocio

### Controladores Principales

#### **DocumentController**
- **Responsabilidad**: Gestión completa de documentos electrónicos
- **Métodos relevantes**:
  - `store()` - Crear nuevo documento
  - `send()` - Enviar documento a SUNAT
  - `email()` - Enviar por correo
  - `toPrint()` - Generar PDF
  - `records()` - Listar documentos con filtros

#### **ItemController**
- **Responsabilidad**: Administración del catálogo de productos
- **Métodos relevantes**:
  - `store()` - Crear/actualizar producto
  - `import()` - Importación masiva
  - `export()` - Exportación de catálogo
  - `searchItems()` - Búsqueda de productos

#### **PersonController**
- **Responsabilidad**: Gestión de clientes y proveedores
- **Métodos relevantes**:
  - `store()` - Crear/actualizar persona
  - `searchCustomers()` - Búsqueda de clientes
  - `import()` - Importación masiva

#### **CompanyController**
- **Responsabilidad**: Configuración de empresa
- **Métodos relevantes**:
  - `store()` - Actualizar datos de empresa
  - `uploadFile()` - Subir certificados

### Servicios y Helpers

#### **DocumentHelper**
- **Responsabilidad**: Lógica de negocio para documentos
- **Funciones**: Validaciones, cálculos, transformaciones

#### **FinanceTrait**
- **Responsabilidad**: Cálculos financieros y contables
- **Funciones**: Cálculo de impuestos, totales, descuentos

### Arquitectura Modular

El sistema utiliza **nwidart/laravel-modules** para organizar funcionalidades en módulos independientes:

- **Document**: Gestión de documentos electrónicos
- **Item**: Administración de productos
- **Inventory**: Control de inventarios
- **POS**: Punto de venta
- **Report**: Reportes y estadísticas
- **MobileApp**: API para aplicación móvil
- **Ecommerce**: Tienda en línea
- **Finance**: Gestión financiera
- **WhatsAppApi**: Integración con WhatsApp

Cada módulo contiene su propia estructura MVC, rutas, migraciones y recursos, permitiendo desarrollo y mantenimiento independiente.

## Módulos Especializados del Sistema

### **Módulos de Facturación**
- **Document**: Gestión completa de documentos electrónicos
- **Dispatch**: Guías de remisión electrónicas
- **Purchase**: Registro de compras y gastos
- **Sale**: Contratos y ventas especializadas

### **Módulos de Inventario y Productos**
- **Item**: Administración de productos y servicios
- **Inventory**: Control de stock y movimientos
- **Production**: Gestión de producción y manufactura

### **Módulos de Punto de Venta**
- **Pos**: Sistema de punto de venta
- **Order**: Gestión de pedidos
- **OrderNote**: Notas de pedido

### **Módulos de Reportes y Finanzas**
- **Report**: Reportes avanzados y estadísticas
- **Finance**: Gestión financiera y contable
- **Account**: Contabilidad y asientos contables

### **Módulos de Integración**
- **MobileApp**: API para aplicación móvil
- **Ecommerce**: Tienda en línea integrada
- **WhatsAppApi**: Integración con WhatsApp Business
- **MercadoPago**: Pasarela de pagos
- **ApiPeruDev**: Servicios de consulta RUC/DNI

### **Módulos de Gestión**
- **Dashboard**: Panel de control y métricas
- **LevelAccess**: Control de acceso por niveles
- **MultiUser**: Gestión de múltiples usuarios
- **Suscription**: Gestión de suscripciones

### **Módulos Especializados por Sector**
- **Restaurant**: Funcionalidades para restaurantes
- **Hotel**: Gestión hotelera
- **BusinessTurn**: Gestión de turnos de negocio

### **Módulos de Servicios Externos**
- **Sire**: Integración con SIRE (SUNAT)
- **Digemid**: Integración con DIGEMID
- **Padron**: Consulta de padrones
- **Services**: Servicios generales

### **Módulos de Configuración**
- **Template**: Plantillas de documentos
- **Offline**: Funcionalidad offline
- **QrApi**: Generación de códigos QR
- **Store**: Configuración de tienda

## Funcionalidades Avanzadas

### **Multi-Tenancy**
- Cada cliente tiene su propia base de datos
- Aislamiento completo de datos
- Configuración independiente por tenant
- Gestión centralizada desde panel administrativo

### **Facturación Electrónica SUNAT**
- Emisión de facturas, boletas, notas de crédito/débito
- Envío automático a SUNAT
- Validación de CDR (Constancia de Recepción)
- Manejo de contingencias
- Resúmenes diarios y comunicaciones de baja

### **API REST Completa**
- Endpoints para todas las funcionalidades principales
- Autenticación por tokens
- Documentación integrada
- Versionado de API

### **Sistema de Permisos Granular**
- Roles por usuario (admin, seller, integrator)
- Permisos por módulo
- Restricciones por establecimiento
- Control de acceso a funcionalidades específicas

### **Integración con Servicios Externos**
- Consulta automática de RUC/DNI
- Tipo de cambio automático
- Envío de documentos por WhatsApp
- Procesamiento de pagos online
- Sincronización con sistemas contables

### **Características Técnicas Avanzadas**

#### **Arquitectura**
- Patrón Repository para acceso a datos
- Service Layer para lógica de negocio
- Event-driven architecture con Observers
- Queue system para procesos pesados
- Cache Redis para optimización

#### **Seguridad**
- Encriptación de contraseñas con bcrypt
- Tokens JWT para API
- Validación CSRF
- Sanitización de inputs
- Logs de auditoría

#### **Performance**
- Lazy loading de relaciones
- Índices optimizados en base de datos
- Compresión de assets
- CDN para archivos estáticos
- Caché de consultas frecuentes

#### **Escalabilidad**
- Arquitectura modular
- Separación de responsabilidades
- Microservicios opcionales
- Load balancing ready
- Database sharding support
