<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $role1 = Role::create(['name' => 'Empleado']);
        $role2 = Role::create(['name' => 'Proveedor']);
        /*$role3 = Role::create(['name' => 'Almacenador']);
        $role4 = Role::create(['name' => 'Supervisor']);
        $role5 = Role::create(['name' => 'RRHH']);
        $role6 = Role::create(['name' => 'Marketing']);*/

        Permission::create(['name' => 'role.index'])->syncRoles([$role1]);
        Permission::create(['name' => 'carrito.index'])->syncRoles([$role1]);


        Permission::create(['name' => 'promociones.index'])->syncRoles([$role1]);
        Permission::create(['name' => 'promociones.create'])->syncRoles([$role1]);
        Permission::create(['name' => 'promociones.update'])->syncRoles([$role1]);
        Permission::create(['name' => 'promociones.delete'])->syncRoles([$role1]);

        Permission::create(['name' => 'cliente.index'])->syncRoles([$role1]);
        Permission::create(['name' => 'cliente.create'])->syncRoles([$role1]);
        Permission::create(['name' => 'cliente.update'])->syncRoles([$role1]);
        Permission::create(['name' => 'cliente.delete'])->syncRoles([$role1]);

        Permission::create(['name' => 'empleado.index'])->syncRoles([$role1]);
        Permission::create(['name' => 'empleado.create'])->syncRoles([$role1]);
        Permission::create(['name' => 'empleado.update'])->syncRoles([$role1]);
        Permission::create(['name' => 'empleado.delete'])->syncRoles([$role1]);

        Permission::create(['name' => 'producto.index'])->syncRoles([$role1]);
        Permission::create(['name' => 'producto.create'])->syncRoles([$role1]);
        Permission::create(['name' => 'producto.update'])->syncRoles([$role1]);
        Permission::create(['name' => 'producto.delete'])->syncRoles([$role1]);

        Permission::create(['name' => 'almacen.index'])->syncRoles([$role1]);
        Permission::create(['name' => 'almacen.show'])->syncRoles([$role1]);
        Permission::create(['name' => 'almacen.create'])->syncRoles([$role1]);
        Permission::create(['name' => 'almacen.update'])->syncRoles([$role1]);
        Permission::create(['name' => 'almacen.delete'])->syncRoles([$role1]);

        Permission::create(['name' => 'categoria.index'])->syncRoles([$role1]);
        Permission::create(['name' => 'categoria.create'])->syncRoles([$role1]);
        Permission::create(['name' => 'categoria.update'])->syncRoles([$role1]);
        Permission::create(['name' => 'categoria.delete'])->syncRoles([$role1]);

        Permission::create(['name' => 'proveedor.index'])->syncRoles([$role1]);
        Permission::create(['name' => 'proveedor.create'])->syncRoles([$role1]);
        Permission::create(['name' => 'proveedor.update'])->syncRoles([$role1]);
        Permission::create(['name' => 'proveedor.delete'])->syncRoles([$role1]);

        Permission::create(['name' => 'subcategoria.index'])->syncRoles([$role1]);
        Permission::create(['name' => 'subcategoria.create'])->syncRoles([$role1]);
        Permission::create(['name' => 'subcategoria.update'])->syncRoles([$role1]);
        Permission::create(['name' => 'subcategoria.delete'])->syncRoles([$role1]);

        Permission::create(['name' => 'menbresias.index'])->syncRoles([$role1]);
        Permission::create(['name' => 'menbresias.create'])->syncRoles([$role1]);
        Permission::create(['name' => 'menbresias.update'])->syncRoles([$role1]);
        Permission::create(['name' => 'menbresias.delete'])->syncRoles([$role1]);

        Permission::create(['name' => 'pagosAdmin.index'])->syncRoles([$role1]);
        Permission::create(['name' => 'pagosAdmin.create'])->syncRoles($role1);
        Permission::create(['name' => 'pagosAdmin.update'])->syncRoles($role1);
        Permission::create(['name' => 'pagosAdmin.delete'])->syncRoles($role1);

        Permission::create(['name' => 'notaVentas.index'])->syncRoles([$role1]);
        Permission::create(['name' => 'notaVentas.show'])->syncRoles([$role1]);
        Permission::create(['name' => 'notaVentas.create'])->syncRoles([$role1]);
        Permission::create(['name' => 'notaVentas.update'])->syncRoles([$role1]);
        Permission::create(['name' => 'notaVentas.delete'])->syncRoles([$role1]);

        Permission::create(['name' => 'compra.index'])->syncRoles([$role1, $role2]);
        Permission::create(['name' => 'compra.show'])->syncRoles([$role1, $role2]);
        Permission::create(['name' => 'compra.create'])->syncRoles([$role1]);
        Permission::create(['name' => 'compra.update'])->syncRoles([$role1, $role2]);
        Permission::create(['name' => 'compra.delete'])->syncRoles([$role1]);

        Permission::create(['name' => 'notaIngreso.index'])->syncRoles([$role1]);
        Permission::create(['name' => 'notaIngreso.show'])->syncRoles([$role1]);
        Permission::create(['name' => 'notaIngreso.create'])->syncRoles([$role1]);
        Permission::create(['name' => 'notaIngreso.update'])->syncRoles([$role1]);
        Permission::create(['name' => 'notaIngreso.delete'])->syncRoles([$role1]);

        Permission::create(['name' => 'notaBaja.index'])->syncRoles([$role1]);
        Permission::create(['name' => 'notaBaja.show'])->syncRoles([$role1]);
        Permission::create(['name' => 'notaBaja.create'])->syncRoles([$role1]);
        Permission::create(['name' => 'notaBaja.update'])->syncRoles([$role1]);
        Permission::create(['name' => 'notaBaja.delete'])->syncRoles([$role1]);

        Permission::create(['name' => 'pedidos.index'])->syncRoles([$role1]);
        Permission::create(['name' => 'pedidos.show'])->syncRoles([$role1]);
        Permission::create(['name' => 'pedidos.update'])->syncRoles([$role1]);
        Permission::create(['name' => 'pedidos.factura'])->syncRoles([$role1]);

        Permission::create(['name' => 'bitacora.index'])->syncRoles([$role1]);
        Permission::create(['name' => 'bitacora.export'])->syncRoles($role1);

        Permission::create(['name' => 'reporte_ventas.index'])->syncRoles([$role1]);
        Permission::create(['name' => 'reporte_compras.index'])->syncRoles($role1);
        Permission::create(['name' => 'reporte_ventas.send'])->syncRoles($role1);
        Permission::create(['name' => 'reporte_compras.send'])->syncRoles($role1);
    }
}
