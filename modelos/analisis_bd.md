# Análisis de Base de Datos - Facturador PRO 7

## Esquema de la Base de Datos

El sistema utiliza una arquitectura **multi-tenant** con dos tipos de bases de datos:

### Base de Datos del Sistema (System)
Contiene información global del sistema y configuración de clientes.

### Base de Datos de Tenant
Cada cliente (tenant) tiene su propia base de datos con las siguientes tablas principales:

## Detalle de Tablas y Columnas

### **Tabla: documents**
**Propósito**: Almacena todos los comprobantes de pago electrónicos

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| user_id | INT | FK, NOT NULL | Usuario que creó el documento |
| external_id | UUID | NOT NULL | ID externo para referencias |
| establishment_id | INT | FK, NOT NULL | Establecimiento emisor |
| establishment | JSON | NOT NULL | Datos del establecimiento |
| soap_type_id | CHAR(2) | FK, NOT NULL | Tipo de envío SOAP |
| state_type_id | CHAR(2) | FK, NOT NULL | Estado del documento |
| ubl_version | VARCHAR | NOT NULL | Versión UBL |
| group_id | CHAR(2) | FK, NOT NULL | Grupo de documento |
| document_type_id | VARCHAR | FK, NOT NULL | Tipo de documento |
| series | CHAR(4) | NOT NULL | Serie del documento |
| number | INT | NOT NULL | Número correlativo |
| date_of_issue | DATE | NOT NULL | Fecha de emisión |
| time_of_issue | TIME | NOT NULL | Hora de emisión |
| customer_id | INT | FK, NOT NULL | Cliente receptor |
| customer | JSON | NOT NULL | Datos del cliente |
| currency_type_id | VARCHAR | FK, NOT NULL | Tipo de moneda |
| total | DECIMAL(12,2) | NOT NULL | Total del documento |
| created_at | TIMESTAMP | NULL | Fecha de creación |
| updated_at | TIMESTAMP | NULL | Fecha de actualización |

**Claves Foráneas**:
- user_id → users(id)
- establishment_id → establishments(id)
- customer_id → persons(id)
- document_type_id → cat_document_types(id)

### **Tabla: items**
**Propósito**: Catálogo de productos y servicios

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| name | VARCHAR | NULL | Nombre del producto |
| description | VARCHAR | NOT NULL | Descripción del producto |
| item_type_id | CHAR(2) | FK, NOT NULL | Tipo de item |
| internal_id | VARCHAR(30) | NULL, INDEX | Código interno |
| item_code | VARCHAR | NULL, INDEX | Código de barras |
| item_code_gs1 | VARCHAR | NULL | Código GS1 |
| unit_type_id | VARCHAR | FK, NOT NULL | Unidad de medida |
| currency_type_id | VARCHAR | FK, NOT NULL | Tipo de moneda |
| sale_unit_price | DECIMAL(16,6) | NOT NULL | Precio de venta |
| purchase_unit_price | DECIMAL(16,6) | DEFAULT 0 | Precio de compra |
| has_isc | BOOLEAN | DEFAULT FALSE | Tiene ISC |
| percentage_isc | DECIMAL(12,2) | DEFAULT 0 | Porcentaje ISC |
| stock | DECIMAL(12,2) | DEFAULT 0 | Stock actual |
| stock_min | DECIMAL(12,2) | DEFAULT 0 | Stock mínimo |
| active | BOOLEAN | DEFAULT TRUE | Estado activo |
| created_at | TIMESTAMP | NULL | Fecha de creación |
| updated_at | TIMESTAMP | NULL | Fecha de actualización |

**Claves Foráneas**:
- item_type_id → item_types(id)
- unit_type_id → cat_unit_types(id)
- currency_type_id → cat_currency_types(id)

### **Tabla: persons**
**Propósito**: Clientes y proveedores

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| type | ENUM | NOT NULL | customers/suppliers |
| identity_document_type_id | VARCHAR | FK, NOT NULL | Tipo de documento |
| number | VARCHAR | NOT NULL | Número de documento |
| name | VARCHAR | NOT NULL | Nombre/Razón social |
| trade_name | VARCHAR | NULL | Nombre comercial |
| country_id | CHAR(2) | FK, NOT NULL | País |
| department_id | CHAR(2) | FK, NULL | Departamento |
| province_id | CHAR(4) | FK, NULL | Provincia |
| district_id | CHAR(6) | FK, NULL | Distrito |
| address | VARCHAR | NULL | Dirección |
| email | VARCHAR | NULL | Correo electrónico |
| telephone | VARCHAR | NULL | Teléfono |
| enabled | BOOLEAN | DEFAULT TRUE, INDEX | Estado habilitado |
| created_at | TIMESTAMP | NULL | Fecha de creación |
| updated_at | TIMESTAMP | NULL | Fecha de actualización |

**Claves Foráneas**:
- identity_document_type_id → cat_identity_document_types(id)
- country_id → countries(id)
- department_id → departments(id)

### **Tabla: companies**
**Propósito**: Datos de la empresa emisora

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| identity_document_type_id | VARCHAR | FK, NOT NULL | Tipo de documento |
| number | VARCHAR | NOT NULL | RUC de la empresa |
| name | VARCHAR | NOT NULL | Razón social |
| trade_name | VARCHAR | NULL | Nombre comercial |
| soap_type_id | CHAR(2) | FK, NOT NULL | Tipo de SOAP |
| soap_username | VARCHAR | NULL | Usuario SUNAT |
| soap_password | VARCHAR | NULL | Contraseña SUNAT |
| certificate | VARCHAR | NULL | Certificado digital |
| logo | VARCHAR | NULL | Logo de la empresa |
| created_at | TIMESTAMP | NULL | Fecha de creación |
| updated_at | TIMESTAMP | NULL | Fecha de actualización |

**Claves Foráneas**:
- identity_document_type_id → cat_identity_document_types(id)
- soap_type_id → soap_types(id)

### **Tabla: users**
**Propósito**: Usuarios del sistema

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| name | VARCHAR | NOT NULL | Nombre completo |
| email | VARCHAR | UNIQUE, NOT NULL | Correo electrónico |
| password | VARCHAR | NOT NULL | Contraseña encriptada |
| api_token | VARCHAR | UNIQUE, NULL | Token para API |
| establishment_id | INT | FK, NULL | Establecimiento asignado |
| type | ENUM | NOT NULL | admin/seller/integrator |
| locked | BOOLEAN | DEFAULT FALSE | Usuario bloqueado |
| identity_document_type_id | VARCHAR | NULL | Tipo de documento |
| number | VARCHAR | NULL | Número de documento |
| document_id | CHAR(255) | NULL | Relación con documentos |
| series_id | INT | NULL | Relación con series |
| created_at | TIMESTAMP | NULL | Fecha de creación |
| updated_at | TIMESTAMP | NULL | Fecha de actualización |

### **Tabla: document_items**
**Propósito**: Líneas de detalle de los documentos

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| document_id | INT | FK, NOT NULL | Documento padre |
| item_id | INT | FK, NOT NULL | Producto/servicio |
| item | JSON | NOT NULL | Datos del item |
| quantity | DECIMAL(12,4) | NOT NULL | Cantidad |
| unit_value | DECIMAL(16,6) | NOT NULL | Valor unitario |
| unit_price | DECIMAL(16,6) | NOT NULL | Precio unitario |
| total_igv | DECIMAL(12,2) | NOT NULL | IGV total |
| total | DECIMAL(12,2) | NOT NULL | Total de la línea |

**Claves Foráneas**:
- document_id → documents(id) ON DELETE CASCADE
- item_id → items(id)

### **Tabla: establishments**
**Propósito**: Sucursales o puntos de venta

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| description | VARCHAR | NOT NULL | Descripción |
| country_id | CHAR(2) | FK, NOT NULL | País |
| department_id | CHAR(2) | FK, NOT NULL | Departamento |
| province_id | CHAR(4) | FK, NOT NULL | Provincia |
| district_id | CHAR(6) | FK, NOT NULL | Distrito |
| address | VARCHAR | NOT NULL | Dirección |
| email | VARCHAR | NULL | Correo electrónico |
| telephone | VARCHAR | NULL | Teléfono |
| code | CHAR(4) | NOT NULL | Código SUNAT |

### **Tabla: series**
**Propósito**: Series de documentos por establecimiento

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| establishment_id | INT | FK, NOT NULL | Establecimiento |
| document_type_id | VARCHAR | FK, NOT NULL | Tipo de documento |
| number | CHAR(4) | NOT NULL | Serie |
| contingency | BOOLEAN | DEFAULT FALSE | Serie de contingencia |

## Análisis de Relaciones

### **Relaciones Fundamentales**

#### **Uno a Muchos (1:N)**

1. **users → documents**
   - Un usuario puede crear múltiples documentos
   - FK: documents.user_id → users.id

2. **persons → documents**
   - Una persona (cliente) puede tener múltiples documentos
   - FK: documents.customer_id → persons.id

3. **establishments → documents**
   - Un establecimiento puede emitir múltiples documentos
   - FK: documents.establishment_id → establishments.id

4. **documents → document_items**
   - Un documento puede tener múltiples líneas de detalle
   - FK: document_items.document_id → documents.id

5. **items → document_items**
   - Un item puede estar en múltiples líneas de documento
   - FK: document_items.item_id → items.id

#### **Muchos a Muchos (N:M)**

1. **users ↔ modules**
   - Tabla intermedia: module_user
   - Gestiona permisos de usuarios por módulo

#### **Uno a Uno (1:1)**

1. **companies → configurations**
   - Cada empresa tiene una configuración única

### **Diagrama de Entidad-Relación (ERD)**

```mermaid
erDiagram
    users ||--o{ documents : creates
    persons ||--o{ documents : receives
    establishments ||--o{ documents : emits
    documents ||--o{ document_items : contains
    items ||--o{ document_items : "is_in"
    
    users {
        int id PK
        string name
        string email UK
        string password
        string type
        int establishment_id FK
        boolean locked
    }
    
    documents {
        int id PK
        uuid external_id
        int user_id FK
        int customer_id FK
        int establishment_id FK
        string document_type_id FK
        string series
        int number
        date date_of_issue
        decimal total
    }
    
    persons {
        int id PK
        enum type
        string identity_document_type_id FK
        string number
        string name
        string address
        string email
        boolean enabled
    }
    
    items {
        int id PK
        string name
        string description
        string internal_id
        string item_code
        decimal sale_unit_price
        decimal stock
        boolean active
    }
    
    document_items {
        int id PK
        int document_id FK
        int item_id FK
        decimal quantity
        decimal unit_price
        decimal total
    }
    
    establishments {
        int id PK
        string description
        string address
        string code
    }
    
    companies {
        int id PK
        string number
        string name
        string certificate
    }
```

### **Índices Importantes**

- **items**: name, description, internal_id, item_code (para búsquedas rápidas)
- **persons**: enabled (para filtrar activos)
- **documents**: date_of_issue, state_type_id (para reportes)

### **Constraints de Integridad**

1. **Unicidad**: 
   - users.email
   - users.api_token
   - Combinación series + number por establishment

2. **Integridad Referencial**:
   - Todas las FK tienen constraints definidos
   - document_items tiene CASCADE DELETE con documents

3. **Validaciones a Nivel de Base**:
   - ENUMs para tipos específicos
   - DECIMALs para precisión monetaria
   - BOOLEANs para estados binarios

## Tablas Adicionales Importantes

### **Tabla: quotations**
**Propósito**: Cotizaciones para clientes

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| user_id | INT | FK, NOT NULL | Usuario que creó |
| external_id | UUID | NOT NULL | ID externo |
| customer_id | INT | FK, NOT NULL | Cliente |
| date_of_issue | DATE | NOT NULL | Fecha de emisión |
| total | DECIMAL(12,2) | NOT NULL | Total de cotización |
| state_type_id | CHAR(2) | FK, NOT NULL | Estado |

### **Tabla: sale_notes**
**Propósito**: Notas de venta (sin valor fiscal)

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| user_id | INT | FK, NOT NULL | Usuario que creó |
| external_id | UUID | NOT NULL | ID externo |
| customer_id | INT | FK, NOT NULL | Cliente |
| date_of_issue | DATE | NOT NULL | Fecha de emisión |
| total | DECIMAL(12,2) | NOT NULL | Total |

### **Tabla: purchases**
**Propósito**: Registro de compras

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| user_id | INT | FK, NOT NULL | Usuario que registró |
| supplier_id | INT | FK, NOT NULL | Proveedor |
| date_of_issue | DATE | NOT NULL | Fecha de compra |
| total | DECIMAL(12,2) | NOT NULL | Total de compra |
| state_type_id | CHAR(2) | FK, NOT NULL | Estado |

### **Tabla: inventories**
**Propósito**: Control de inventarios por almacén

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| item_id | INT | FK, NOT NULL | Producto |
| warehouse_id | INT | FK, NOT NULL | Almacén |
| stock | DECIMAL(12,4) | NOT NULL | Stock actual |
| stock_min | DECIMAL(12,4) | DEFAULT 0 | Stock mínimo |

### **Tabla: kardex**
**Propósito**: Movimientos de inventario (kardex)

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| date_of_issue | DATE | NOT NULL | Fecha del movimiento |
| item_id | INT | FK, NOT NULL | Producto |
| warehouse_id | INT | FK, NOT NULL | Almacén |
| quantity | DECIMAL(12,4) | NOT NULL | Cantidad (+ entrada, - salida) |
| unit_cost | DECIMAL(12,4) | NOT NULL | Costo unitario |

### **Tabla: configurations**
**Propósito**: Configuraciones del sistema por tenant

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| send_auto | BOOLEAN | DEFAULT FALSE | Envío automático SUNAT |
| cron | BOOLEAN | DEFAULT FALSE | Tareas programadas |
| quantity_limit | INT | DEFAULT 0 | Límite de documentos |
| date_time_start | DATETIME | NULL | Fecha inicio restricción |

### **Tabla: banks**
**Propósito**: Catálogo de bancos

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| description | VARCHAR | NOT NULL | Nombre del banco |
| active | BOOLEAN | DEFAULT TRUE | Estado activo |

### **Tabla: bank_accounts**
**Propósito**: Cuentas bancarias de la empresa

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| bank_id | INT | FK, NOT NULL | Banco |
| description | VARCHAR | NOT NULL | Descripción de cuenta |
| number | VARCHAR | NOT NULL | Número de cuenta |
| currency_type_id | VARCHAR | FK, NOT NULL | Moneda |
| initial_balance | DECIMAL(12,2) | DEFAULT 0 | Saldo inicial |

### **Tabla: payment_method_types**
**Propósito**: Métodos de pago disponibles

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | CHAR(2) | PK | Código SUNAT |
| description | VARCHAR | NOT NULL | Descripción |
| has_card | BOOLEAN | DEFAULT FALSE | Requiere tarjeta |
| charge | DECIMAL(12,2) | DEFAULT 0 | Comisión |

## Tablas de Catálogos SUNAT

### **Tabla: cat_document_types**
**Propósito**: Tipos de documento según SUNAT

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | VARCHAR | PK | Código SUNAT |
| description | VARCHAR | NOT NULL | Descripción |
| active | BOOLEAN | DEFAULT TRUE | Estado activo |

**Valores principales**:
- '01': Factura
- '03': Boleta de Venta
- '07': Nota de Crédito
- '08': Nota de Débito

### **Tabla: cat_currency_types**
**Propósito**: Tipos de moneda

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | VARCHAR | PK | Código ISO |
| description | VARCHAR | NOT NULL | Descripción |
| symbol | VARCHAR | NOT NULL | Símbolo |

**Valores principales**:
- 'PEN': Sol Peruano
- 'USD': Dólar Americano
- 'EUR': Euro

### **Tabla: cat_identity_document_types**
**Propósito**: Tipos de documento de identidad

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | VARCHAR | PK | Código SUNAT |
| description | VARCHAR | NOT NULL | Descripción |
| length | INT | NOT NULL | Longitud del documento |

**Valores principales**:
- '1': DNI (8 dígitos)
- '6': RUC (11 dígitos)
- '4': Carnet de Extranjería

### **Tabla: cat_unit_types**
**Propósito**: Unidades de medida

| Columna | Tipo | Constraints | Descripción |
|---------|------|-------------|-------------|
| id | VARCHAR | PK | Código SUNAT |
| description | VARCHAR | NOT NULL | Descripción |
| symbol | VARCHAR | NOT NULL | Símbolo |

**Valores principales**:
- 'NIU': Unidad
- 'KGM': Kilogramo
- 'MTR': Metro

## Relaciones Adicionales del Sistema

### **Relaciones de Inventario**
```mermaid
erDiagram
    items ||--o{ inventories : "has_stock_in"
    warehouses ||--o{ inventories : contains
    items ||--o{ kardex : "has_movements"
    warehouses ||--o{ kardex : "movements_in"

    inventories {
        int item_id FK
        int warehouse_id FK
        decimal stock
        decimal stock_min
    }

    kardex {
        int item_id FK
        int warehouse_id FK
        decimal quantity
        decimal unit_cost
        date date_of_issue
    }
```

### **Relaciones Financieras**
```mermaid
erDiagram
    banks ||--o{ bank_accounts : has
    companies ||--o{ bank_accounts : owns
    documents ||--o{ document_payments : "paid_with"
    payment_method_types ||--o{ document_payments : "payment_method"

    bank_accounts {
        int bank_id FK
        string number
        decimal initial_balance
    }

    document_payments {
        int document_id FK
        string payment_method_type_id FK
        decimal payment
        date date_of_payment
    }
```

## Índices y Optimizaciones

### **Índices Críticos para Performance**

1. **Búsquedas de Productos**:
   - items(name, description, internal_id, item_code)
   - items(active) para filtrar productos activos

2. **Consultas de Documentos**:
   - documents(date_of_issue) para reportes por fecha
   - documents(state_type_id) para filtrar por estado
   - documents(customer_id) para historial de cliente

3. **Control de Inventario**:
   - inventories(item_id, warehouse_id) índice compuesto
   - kardex(item_id, date_of_issue) para movimientos

4. **Gestión de Personas**:
   - persons(type, enabled) para filtrar clientes/proveedores activos
   - persons(number) para búsqueda por documento

### **Particionamiento Recomendado**

Para sistemas con alto volumen de transacciones:

1. **Tabla documents**: Partición por año de date_of_issue
2. **Tabla kardex**: Partición por mes de date_of_issue
3. **Tabla document_items**: Hereda partición de documents

### **Estrategias de Backup**

1. **Backup Completo**: Semanal de toda la base
2. **Backup Incremental**: Diario de transacciones
3. **Backup de Catálogos**: Mensual (datos maestros)
4. **Replicación**: Master-Slave para lectura
