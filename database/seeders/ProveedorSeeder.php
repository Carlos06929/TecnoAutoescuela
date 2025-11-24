<?php

namespace Database\Seeders;

use App\Models\Proveedor;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProveedorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Proveedor::create([
            'nombre' => 'ALL EXPERIENCE ON COMPUTING SOLUTIONS S.R.L.',
            'correo' => 'ComputingSolution@gmail.com',
            'celular' => '2422898',
            'direccion' => 'Calle Andrés Muñoz N° 2394, Zona Sopocachi',
        ]);

        User::create([
            'name' => 'ALL EXPERIENCE ON COMPUTING SOLUTIONS S.R.L.',
            'email' => 'ComputingSolution@gmail.com',
            'password' => '123456789Ab*',
            'telefono' => '2422898',
            'tipo' => 'Proveedor',
        ])->assignRole('Proveedor');

        Proveedor::create([
            'nombre' => 'CREATIVO COMPUTACIÓN Y SISTEMAS',
            'correo' => 'ComputacionSistemas@gmail.com',
            'celular' => '2311277',
            'direccion' => 'Calle Mexico N° 1405, Zona San Pedro',
        ]);

        User::create([
            'name' => 'CREATIVO COMPUTACIÓN Y SISTEMAS',
            'email' => 'ComputacionSistemas@gmail.com',
            'password' => '123456789Ab*',
            'telefono' => '2311277',
            'tipo' => 'Proveedor',
        ])->assignRole('Proveedor');

        Proveedor::create([
            'nombre' => 'EXPERT INOVA NETWORKS S.R.L.',
            'correo' => 'ExpertInova@gmail.com',
            'celular' => '2906508',
            'direccion' => 'Calle Mexico casi esquina Colombia N° 1418, Zona San Pedro',
        ]);

        User::create([
            'name' => 'EXPERT INOVA NETWORKS S.R.L.',
            'email' => 'ExpertInova@gmail.com',
            'password' => '123456789Ab*',
            'telefono' => '2906508',
            'tipo' => 'Proveedor',
        ])->assignRole('Proveedor');

        Proveedor::create([
            'nombre' => 'FFIL´S COMPANY S.R.L.',
            'correo' => 'FFILS@gmail.com',
            'celular' => '77710447',
            'direccion' => 'Avenida Busch N° 1196, Zona Miraflores',
        ]);

        User::create([
            'name' => 'FFIL´S COMPANY S.R.L.',
            'email' => 'FFILS@gmail.com',
            'password' => '123456789Ab*',
            'telefono' => '77710447',
            'tipo' => 'Proveedor',
        ])->assignRole('Proveedor');

        Proveedor::create([
            'nombre' => 'INTERFAZ',
            'correo' => 'Interfaz@gmail.com',
            'celular' => '2217098',
            'direccion' => 'Calle México Nº 1487 Zona San Pedro',
        ]);

        User::create([
            'name' => 'INTERFAZ',
            'email' => 'Interfaz@gmail.com',
            'password' => '123456789Ab*',
            'telefono' => '2217098',
            'tipo' => 'Proveedor',
        ])->assignRole('Proveedor');

        Proveedor::create([
            'nombre' => 'SISCOTEC S.R.L.',
            'correo' => 'Siscotec@gmail.com',
            'celular' => '3576565',
            'direccion' => 'Calle Jorge Saenz N° 1005, Zona Miraflores',
        ]);

        User::create([
            'name' => 'SISCOTEC S.R.L.',
            'email' => 'Siscotec@gmail.com',
            'password' => '123456789Ab*',
            'telefono' => '3576565',
            'tipo' => 'Proveedor',
        ])->assignRole('Proveedor');

        Proveedor::create([
            'nombre' => 'SUPER POWER',
            'correo' => 'SPower@gmail.com',
            'celular' => '2311010',
            'direccion' => 'Calle Mexico N° 1457, Zona San Pedro',
        ]);

        User::create([
            'name' => 'SUPER POWER',
            'email' => 'SPower@gmail.com',
            'password' => '123456789Ab*',
            'telefono' => '2311010',
            'tipo' => 'Proveedor',
        ])->assignRole('Proveedor');

        Proveedor::create([
            'nombre' => 'WAPLINE',
            'correo' => 'Wapline@gmail.com',
            'celular' => '2810015',
            'direccion' => 'Calle Murillo N° 1379, Zona San Pedro',
        ]);

        User::create([
            'name' => 'WAPLINE',
            'email' => 'Wapline@gmail.com',
            'password' => '123456789Ab*',
            'telefono' => '2810015',
            'tipo' => 'Proveedor',
        ])->assignRole('Proveedor');
    }
}
