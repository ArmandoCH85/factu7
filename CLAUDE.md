# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

**Facturador PRO 7** is a comprehensive multi-tenant electronic billing system built on Laravel 5.7 with a modular architecture. It serves businesses in Peru with electronic invoicing capabilities compliant with SUNAT (Peru's tax administration) requirements.

## Technology Stack

- **Laravel**: 5.7.*
- **PHP**: ^7.1.3
- **Database**: MySQL with multi-tenant architecture
- **Multi-tenancy**: hyn/multi-tenant 5.*
- **Frontend**: Vue.js 2.5.7 + Bootstrap 4.3.1 + Element UI
- **Module System**: nwidart/laravel-modules ^5.0
- **PDF Generation**: barryvdh/laravel-dompdf
- **Excel**: maatwebsite/excel
- **Image Processing**: intervention/image

## Development Commands

### Laravel Artisan Commands
```bash
# Start development server
php artisan serve

# Run migrations for system database
php artisan migrate

# Run tenant-specific migrations
php artisan migrate --database=tenant

# Clear all caches
php artisan optimize:clear
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Generate application key
php artisan key:generate

# Create module
php artisan module:make ModuleName

# List all modules
php artisan module:list

# Enable/disable module
php artisan module:enable ModuleName
php artisan module:disable ModuleName
```

### NPM/Frontend Commands
```bash
# Install dependencies
npm install

# Development build with watch
npm run dev
npm run watch

# Production build
npm run production

# Hot reload development
npm run hot
```

### Testing Commands
```bash
# Run PHPUnit tests
vendor/bin/phpunit

# Run specific test
vendor/bin/phpunit --filter TestName

# Run Dusk browser tests
php artisan dusk
```

### Custom Tenant Commands
```bash
# Process pending documents
php artisan documents:process

# Send documents to SUNAT
php artisan documents:send

# Query document status
php artisan documents:query

# Generate backups
php artisan backup:database
```

## Multi-Tenant Architecture

This system implements a **database-per-tenant** architecture with clear separation:

### System Level (Landlord)
- **Connection**: `system` database
- **Models**: `App\Models\System\*` 
- **Purpose**: Manages tenants, plans, configurations, and global settings
- **URL**: Main domain (e.g., admin.facturador.com)

### Tenant Level (Individual Clients)
- **Connection**: Separate database per tenant (`tenant_uuid`)
- **Models**: `App\Models\Tenant\*`
- **Purpose**: Individual business operations, invoicing, inventory
- **URL**: Subdomain per tenant (e.g., cliente1.facturador.com)

### Key Traits
- `UsesTenantConnection`: Forces model to use tenant database
- `UsesSystemConnection`: Forces model to use system database
- `SellerIdTrait`: Automatically assigns seller to records
- `LockedEmissionTrait`: Controls document emission permissions

## Module Structure

The application uses a modular architecture with 30+ modules:

### Core Modules
- **Dashboard**: Main dashboard and analytics
- **Document**: Electronic document generation and SUNAT compliance
- **Item**: Product and service management
- **Inventory**: Stock control and warehouse management
- **Account**: Accounting and financial management
- **Report**: Business intelligence and reporting

### Integration Modules  
- **MobileApp**: Mobile API endpoints
- **Ecommerce**: Online store integration
- **MercadoPago**: Payment gateway integration
- **WhatsAppApi**: WhatsApp messaging integration
- **ApiPeruDev**: RUC/DNI validation services

### Module File Structure
```
modules/ModuleName/
├── Config/config.php
├── Http/Controllers/
├── Models/
├── Providers/
├── Resources/
│   ├── assets/js/
│   └── views/
├── Routes/
│   ├── web.php
│   └── api.php
├── composer.json
├── module.json
└── package.json
```

## Database Connections

### Configuration (config/database.php)
- `system`: Main system database for tenant management
- `tenant`: Dynamic tenant-specific databases
- Multi-tenant handled via `hyn/multi-tenant` package

### Migration Paths
- System migrations: `database/migrations/`
- Tenant migrations: `database/migrations/tenant/`

## Key Development Patterns

### Model Patterns
```php
// System models extend and use system connection
class Client extends Model
{
    use UsesSystemConnection;
}

// Tenant models extend base tenant model
class Document extends ModelTenant
{
    // Automatically uses tenant connection
}
```

### Controller Patterns
```php
// System controllers
namespace App\Http\Controllers\System;

// Tenant controllers  
namespace App\Http\Controllers\Tenant;

// Module controllers
namespace Modules\ModuleName\Http\Controllers;
```

### Middleware Stack
- `EagerIdentification`: Identifies tenant by hostname
- `HostnameActions`: Handles tenant-specific actions
- `LockedTenant`: Checks if tenant is blocked
- `PermissionMiddleware`: Role-based permissions

## Frontend Architecture

### Vue.js Structure
- **System Views**: Tenant management, plans, global config
- **Tenant Views**: Business operations, invoicing, inventory
- **Shared Components**: Common UI elements

### Webpack Configuration
- Multiple entry points for different sections
- Module-specific asset compilation
- Vue component extraction
- Source maps for development

### CSS Framework
- Bootstrap 4.3.1 base framework
- Custom SCSS in `resources/sass/`
- Module-specific styles
- Responsive design patterns

## API Architecture

### System API (Landlord Management)
- Tenant CRUD operations
- Plan management
- System configuration
- Usage monitoring

### Tenant API (Business Operations)
- Document generation and SUNAT submission
- Inventory management
- Customer/supplier management
- Business reporting

### Authentication
- System level: `auth:system` guard
- Tenant level: `auth:web` or `auth:api` guards
- API tokens for mobile app integration

## Electronic Invoicing (SUNAT Integration)

### Document Flow
1. **Create Document**: Generate invoice/receipt data
2. **XML Generation**: Create SUNAT-compliant XML
3. **Digital Signing**: Sign XML with digital certificate
4. **PDF Generation**: Create printable PDF
5. **SUNAT Submission**: Send to tax authority
6. **Status Tracking**: Monitor acceptance/rejection

### Key Classes
- `Facturalo`: Main invoicing engine
- `WsClient`: SOAP client for SUNAT communication
- `XmlSigned`: Digital signature handling
- `Template`: PDF template rendering

## Development Guidelines

### Code Organization
- Follow PSR-4 autoloading standards
- Use appropriate namespaces for System vs Tenant code
- Implement proper separation of concerns between modules
- Use Laravel's built-in features (Eloquent, Collections, etc.)

### Database Best Practices
- Always use proper connections (system vs tenant)
- Use migrations for schema changes
- Implement proper foreign key constraints
- Use database seeders for initial data

### Security Considerations
- Validate tenant access on every request
- Use HTTPS for production deployments
- Implement proper input validation
- Secure storage of digital certificates
- Role-based access control

### Testing Approach
- Unit tests for business logic
- Feature tests for API endpoints
- Browser tests with Laravel Dusk
- Separate test databases for system and tenant testing

## Environment Configuration

### Required Environment Variables
```env
# Application
APP_URL_BASE=https://your-domain.com
TENANCY_DEFAULT_HOSTNAME=your-domain.com

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=facturador_system

# Tenancy
TENANCY_SYSTEM_CONNECTION_NAME=system
TENANCY_TENANT_CONNECTION_NAME=tenant
TENANCY_DATABASE_DIVISION_MODE=database

# SUNAT Configuration (per tenant)
CERTIFICATE_PATH=storage/certificates/
SOAP_URL=https://e-beta.sunat.gob.pe/ol-ti-itcpfegem-beta/billService

# Additional services
REDIS_HOST=127.0.0.1
MAIL_MAILER=smtp
```

### Development vs Production
- Use `.env.example` as template
- Configure different database settings per environment
- Set appropriate debug levels
- Configure proper SSL certificates for production

## Directrices de Comunicación

### Idioma de Respuesta
**SIEMPRE responde en español** cuando trabajes en este repositorio. Todas las explicaciones, comentarios, documentación y comunicación deben estar en español, ya que es un sistema desarrollado para el mercado peruano.

### Ejemplos de Comunicación
- ✅ "He creado el controlador para gestionar los documentos electrónicos"
- ✅ "Se ha encontrado un error en la migración de la base de datos"
- ✅ "El módulo de facturación está funcionando correctamente"
- ❌ "I have created the controller for managing electronic documents"

### Documentación de Código
- Los comentarios en el código pueden estar en inglés o español según el contexto
- La documentación técnica debe estar en español
- Los mensajes de error y validación deben estar en español
- Los logs y mensajes del sistema deben estar en español

This documentation provides the foundation for understanding and working with the Facturador PRO 7 codebase effectively.