<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Permission System Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration for the permission system
    | including available permissions, modules, and security settings.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Log Access
    |--------------------------------------------------------------------------
    |
    | When enabled, all permission checks will be logged for auditing purposes.
    | This can be useful for security monitoring but may impact performance.
    |
    */
    'log_access' => env('PERMISSIONS_LOG_ACCESS', false),

    /*
    |--------------------------------------------------------------------------
    | Available Permissions
    |--------------------------------------------------------------------------
    |
    | Define all available permissions in the system organized by modules.
    | Each permission should follow the format: module.action
    |
    */
    'permissions' => [
        'documents' => [
            'documents.create' => 'Crear documentos',
            'documents.read' => 'Ver documentos',
            'documents.update' => 'Editar documentos',
            'documents.delete' => 'Eliminar documentos',
            'documents.send' => 'Enviar documentos',
            'documents.export' => 'Exportar documentos',
            'documents.cancel' => 'Anular documentos',
        ],
        'items' => [
            'items.create' => 'Crear productos',
            'items.read' => 'Ver productos',
            'items.update' => 'Editar productos',
            'items.delete' => 'Eliminar productos',
            'items.import' => 'Importar productos',
            'items.export' => 'Exportar productos',
        ],
        'customers' => [
            'customers.create' => 'Crear clientes',
            'customers.read' => 'Ver clientes',
            'customers.update' => 'Editar clientes',
            'customers.delete' => 'Eliminar clientes',
            'customers.import' => 'Importar clientes',
            'customers.export' => 'Exportar clientes',
        ],
        'users' => [
            'users.create' => 'Crear usuarios',
            'users.read' => 'Ver usuarios',
            'users.update' => 'Editar usuarios',
            'users.delete' => 'Eliminar usuarios',
        ],
        'reports' => [
            'reports.read' => 'Ver reportes',
            'reports.export' => 'Exportar reportes',
            'reports.advanced' => 'Reportes avanzados',
        ],
        'inventory' => [
            'inventory.read' => 'Ver inventario',
            'inventory.update' => 'Actualizar inventario',
            'inventory.transfer' => 'Transferir inventario',
            'inventory.adjust' => 'Ajustar inventario',
        ],
        'purchases' => [
            'purchases.create' => 'Crear compras',
            'purchases.read' => 'Ver compras',
            'purchases.update' => 'Editar compras',
            'purchases.delete' => 'Eliminar compras',
            'purchases.approve' => 'Aprobar compras',
        ],
        'settings' => [
            'settings.read' => 'Ver configuración',
            'settings.update' => 'Editar configuración',
            'settings.advanced' => 'Configuración avanzada',
        ],
        'sales' => [
            'sales.create' => 'Crear ventas',
            'sales.read' => 'Ver ventas',
            'sales.update' => 'Editar ventas',
            'sales.delete' => 'Eliminar ventas',
        ],
        'finance' => [
            'finance.read' => 'Ver finanzas',
            'finance.create' => 'Crear movimientos financieros',
            'finance.update' => 'Editar movimientos financieros',
            'finance.delete' => 'Eliminar movimientos financieros',
        ],
        'organization' => [
            'organization.read' => 'Ver organización',
            'organization.create' => 'Crear estructura organizacional',
            'organization.update' => 'Editar estructura organizacional',
            'organization.delete' => 'Eliminar estructura organizacional',
        ],
        'roles' => [
            'roles.read' => 'Ver roles',
            'roles.create' => 'Crear roles',
            'roles.update' => 'Editar roles',
            'roles.delete' => 'Eliminar roles',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Module Names
    |--------------------------------------------------------------------------
    |
    | Human-readable names for modules used in the interface.
    |
    */
    'module_names' => [
        'documents' => 'Documentos',
        'items' => 'Productos',
        'customers' => 'Clientes',
        'users' => 'Usuarios',
        'reports' => 'Reportes',
        'inventory' => 'Inventario',
        'purchases' => 'Compras',
        'settings' => 'Configuración',
        'sales' => 'Ventas',
        'finance' => 'Finanzas',
        'organization' => 'Organización',
        'roles' => 'Roles',
    ],

    /*
    |--------------------------------------------------------------------------
    | Action Names
    |--------------------------------------------------------------------------
    |
    | Human-readable names for actions used in the interface.
    |
    */
    'action_names' => [
        'create' => 'Crear',
        'read' => 'Ver',
        'update' => 'Editar',
        'delete' => 'Eliminar',
        'send' => 'Enviar',
        'export' => 'Exportar',
        'import' => 'Importar',
        'approve' => 'Aprobar',
        'reject' => 'Rechazar',
        'cancel' => 'Cancelar',
        'transfer' => 'Transferir',
        'adjust' => 'Ajustar',
        'advanced' => 'Avanzado',
    ],

    /*
    |--------------------------------------------------------------------------
    | Critical Permissions
    |--------------------------------------------------------------------------
    |
    | Permissions that are considered critical and require special handling.
    | These permissions cannot be removed from certain roles or require
    | additional confirmation before being modified.
    |
    */
    'critical_permissions' => [
        'users.create',
        'users.update',
        'users.delete',
        'roles.create',
        'roles.update',
        'roles.delete',
        'settings.update',
        'settings.advanced',
        'organization.delete',
    ],

    /*
    |--------------------------------------------------------------------------
    | Reserved Role Names
    |--------------------------------------------------------------------------
    |
    | Role names that cannot be used when creating new roles.
    |
    */
    'reserved_role_names' => [
        'system',
        'root',
        'admin',
        'administrator',
        'superadmin',
        'super-admin',
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Permissions by User Type
    |--------------------------------------------------------------------------
    |
    | Default permissions assigned to users based on their type.
    |
    */
    'default_permissions' => [
        'admin' => [
            'documents.create',
            'documents.read',
            'documents.update',
            'documents.delete',
            'documents.send',
            'items.create',
            'items.read',
            'items.update',
            'customers.create',
            'customers.read',
            'customers.update',
            'users.read',
            'reports.read',
            'reports.export',
            'inventory.read',
            'purchases.create',
            'purchases.read',
            'sales.create',
            'sales.read',
            'finance.read',
            'organization.read',
            'roles.read',
        ],
        'seller' => [
            'documents.create',
            'documents.read',
            'documents.send',
            'items.read',
            'customers.create',
            'customers.read',
            'customers.update',
            'reports.read',
            'inventory.read',
            'sales.create',
            'sales.read',
        ],
        'integrator' => [
            'documents.read',
            'items.read',
            'customers.read',
            'reports.read',
            'inventory.read',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Permission Groups
    |--------------------------------------------------------------------------
    |
    | Predefined groups of permissions for easy assignment.
    |
    */
    'permission_groups' => [
        'basic_user' => [
            'documents.read',
            'items.read',
            'customers.read',
            'reports.read',
        ],
        'sales_user' => [
            'documents.create',
            'documents.read',
            'documents.send',
            'items.read',
            'customers.create',
            'customers.read',
            'customers.update',
            'sales.create',
            'sales.read',
        ],
        'admin_user' => [
            'documents.create',
            'documents.read',
            'documents.update',
            'documents.delete',
            'items.create',
            'items.read',
            'items.update',
            'customers.create',
            'customers.read',
            'customers.update',
            'users.read',
            'reports.read',
            'reports.export',
            'organization.read',
        ],
        'super_admin' => [
            // All permissions - will be populated dynamically
        ],
    ],

];
