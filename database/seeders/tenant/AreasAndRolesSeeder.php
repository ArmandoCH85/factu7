<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;
use App\Models\Tenant\Area;
use App\Models\Tenant\JobPosition;
use App\Models\Tenant\Role;

class AreasAndRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->createAreas();
        $this->createRoles();
    }

    /**
     * Crear áreas y puestos de trabajo por defecto
     */
    private function createAreas()
    {
        // Área de Administración
        $administracion = Area::create([
            'name' => 'Administración',
            'parent_id' => null,
            'status' => true,
        ]);

        JobPosition::create([
            'name' => 'Gerente General',
            'area_id' => $administracion->id,
            'status' => true,
        ]);

        JobPosition::create([
            'name' => 'Administrador',
            'area_id' => $administracion->id,
            'status' => true,
        ]);

        JobPosition::create([
            'name' => 'Asistente Administrativo',
            'area_id' => $administracion->id,
            'status' => true,
        ]);

        // Área de Ventas
        $ventas = Area::create([
            'name' => 'Ventas',
            'parent_id' => null,
            'status' => true,
        ]);

        JobPosition::create([
            'name' => 'Jefe de Ventas',
            'area_id' => $ventas->id,
            'status' => true,
        ]);

        JobPosition::create([
            'name' => 'Vendedor',
            'area_id' => $ventas->id,
            'status' => true,
        ]);

        JobPosition::create([
            'name' => 'Ejecutivo de Ventas',
            'area_id' => $ventas->id,
            'status' => true,
        ]);

        // Área de Contabilidad
        $contabilidad = Area::create([
            'name' => 'Contabilidad',
            'parent_id' => $administracion->id,
            'status' => true,
        ]);

        JobPosition::create([
            'name' => 'Contador',
            'area_id' => $contabilidad->id,
            'status' => true,
        ]);

        JobPosition::create([
            'name' => 'Asistente Contable',
            'area_id' => $contabilidad->id,
            'status' => true,
        ]);

        // Área de Almacén
        $almacen = Area::create([
            'name' => 'Almacén',
            'parent_id' => null,
            'status' => true,
        ]);

        JobPosition::create([
            'name' => 'Jefe de Almacén',
            'area_id' => $almacen->id,
            'status' => true,
        ]);

        JobPosition::create([
            'name' => 'Almacenero',
            'area_id' => $almacen->id,
            'status' => true,
        ]);

        // Área de Compras
        $compras = Area::create([
            'name' => 'Compras',
            'parent_id' => null,
            'status' => true,
        ]);

        JobPosition::create([
            'name' => 'Jefe de Compras',
            'area_id' => $compras->id,
            'status' => true,
        ]);

        JobPosition::create([
            'name' => 'Asistente de Compras',
            'area_id' => $compras->id,
            'status' => true,
        ]);
    }

    /**
     * Crear roles y permisos por defecto
     */
    private function createRoles()
    {
        // Rol Super Administrador
        $superAdmin = Role::create([
            'name' => 'Super Administrador',
            'description' => 'Acceso completo a todas las funcionalidades del sistema',
        ]);

        $superAdminPermissions = [
            'users.create',
            'users.read',
            'users.update',
            'users.delete',
            'documents.create',
            'documents.read',
            'documents.update',
            'documents.delete',
            'documents.send',
            'items.create',
            'items.read',
            'items.update',
            'items.delete',
            'customers.create',
            'customers.read',
            'customers.update',
            'customers.delete',
            'reports.read',
            'reports.export',
            'inventory.create',
            'inventory.read',
            'inventory.update',
            'inventory.delete',
            'purchases.create',
            'purchases.read',
            'purchases.update',
            'purchases.delete',
            'settings.read',
            'settings.update',
        ];

        $superAdmin->syncPermissions($superAdminPermissions);

        // Rol Administrador
        $admin = Role::create([
            'name' => 'Administrador',
            'description' => 'Acceso a la mayoría de funcionalidades administrativas',
        ]);

        $adminPermissions = [
            'users.read',
            'users.update',
            'documents.create',
            'documents.read',
            'documents.update',
            'documents.send',
            'items.create',
            'items.read',
            'items.update',
            'customers.create',
            'customers.read',
            'customers.update',
            'reports.read',
            'reports.export',
            'inventory.read',
            'inventory.update',
            'purchases.create',
            'purchases.read',
            'purchases.update',
            'settings.read',
        ];

        $admin->syncPermissions($adminPermissions);

        // Rol Vendedor
        $vendedor = Role::create([
            'name' => 'Vendedor',
            'description' => 'Acceso a funcionalidades de ventas y facturación',
        ]);

        $vendedorPermissions = [
            'documents.create',
            'documents.read',
            'documents.send',
            'items.read',
            'customers.create',
            'customers.read',
            'customers.update',
            'inventory.read',
        ];

        $vendedor->syncPermissions($vendedorPermissions);

        // Rol Contador
        $contador = Role::create([
            'name' => 'Contador',
            'description' => 'Acceso a funcionalidades contables y reportes',
        ]);

        $contadorPermissions = [
            'documents.read',
            'reports.read',
            'reports.export',
            'purchases.read',
            'customers.read',
            'items.read',
        ];

        $contador->syncPermissions($contadorPermissions);

        // Rol Almacenero
        $almacenero = Role::create([
            'name' => 'Almacenero',
            'description' => 'Acceso a funcionalidades de inventario y almacén',
        ]);

        $almaceneroPermissions = [
            'items.read',
            'items.update',
            'inventory.create',
            'inventory.read',
            'inventory.update',
            'purchases.read',
        ];

        $almacenero->syncPermissions($almaceneroPermissions);

        // Rol Comprador
        $comprador = Role::create([
            'name' => 'Comprador',
            'description' => 'Acceso a funcionalidades de compras y proveedores',
        ]);

        $compradorPermissions = [
            'purchases.create',
            'purchases.read',
            'purchases.update',
            'customers.create',
            'customers.read',
            'customers.update',
            'items.read',
            'inventory.read',
        ];

        $comprador->syncPermissions($compradorPermissions);
    }
}
