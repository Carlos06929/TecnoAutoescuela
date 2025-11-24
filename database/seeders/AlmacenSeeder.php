<?php

namespace Database\Seeders;

use App\Models\Almacen;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AlmacenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Almacen::create([
            'nombre' => 'Almacen 1',
            'direccion' => 'Direccion 1',
        ]);
        
        Almacen::create([
            'nombre' => 'Almacen 2',
            'direccion' => 'Direccion 2',
        ]);
        
        Almacen::create([
            'nombre' => 'Almacen 3',
            'direccion' => 'Direccion 3',
        ]);
    }
}
