<?php

namespace Database\Seeders;

use App\Models\ProductoAlmacen;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductoAlmacenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ProductoAlmacen::create([
            'stock' => 10,
            'producto_id' => 1,
            'almacen_id' => 1,
        ]);

        ProductoAlmacen::create([
            'stock' => 20,
            'producto_id' => 2,
            'almacen_id' => 1,
        ]);

        ProductoAlmacen::create([
            'stock' => 30,
            'producto_id' => 3,
            'almacen_id' => 1,
        ]);

        ProductoAlmacen::create([
            'stock' => 40,
            'producto_id' => 4,
            'almacen_id' => 2,
        ]);

        ProductoAlmacen::create([
            'stock' => 50,
            'producto_id' => 5,
            'almacen_id' => 2,
        ]);

        ProductoAlmacen::create([
            'stock' => 60,
            'producto_id' => 6,
            'almacen_id' => 2,
        ]);

        ProductoAlmacen::create([
            'stock' => 70,
            'producto_id' => 7,
            'almacen_id' => 3,
        ]);

        ProductoAlmacen::create([
            'stock' => 80,
            'producto_id' => 8,
            'almacen_id' => 3,
        ]);

        ProductoAlmacen::create([
            'stock' => 90,
            'producto_id' => 9,
            'almacen_id' => 3,
        ]);

        ProductoAlmacen::create([
            'stock' => 0,
            'producto_id' => 10,
            'almacen_id' => 3,
        ]);
    }
}
