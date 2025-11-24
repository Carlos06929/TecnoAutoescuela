<?php

namespace Database\Seeders;

use App\Models\Subcategoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubcategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Subcategorías para "Fundas y Carcasas" (categoria_id = 1)
        Subcategoria::create([
            'nombre' => 'Fundas Transparentes',
            'categoria_id' => 1
        ]);

        Subcategoria::create([
            'nombre' => 'Fundas Antigolpes',
            'categoria_id' => 1
        ]);

        Subcategoria::create([
            'nombre' => 'Carcasas Personalizadas',
            'categoria_id' => 1
        ]);

        // Subcategorías para "Protectores de Pantalla" (categoria_id = 2)
        Subcategoria::create([
            'nombre' => 'Vidrio Templado',
            'categoria_id' => 2
        ]);

        Subcategoria::create([
            'nombre' => 'Protectores de Privacidad',
            'categoria_id' => 2
        ]);

        Subcategoria::create([
            'nombre' => 'Protectores de Hidrogel',
            'categoria_id' => 2
        ]);

        // Subcategorías para "Carga y Energía" (categoria_id = 3)
        Subcategoria::create([
            'nombre' => 'Cargadores Rápidos',
            'categoria_id' => 3
        ]);

        Subcategoria::create([
            'nombre' => 'Power Banks',
            'categoria_id' => 3
        ]);

        Subcategoria::create([
            'nombre' => 'Cables de Carga',
            'categoria_id' => 3
        ]);

        // Subcategorías para "Audio" (categoria_id = 4)
        Subcategoria::create([
            'nombre' => 'Auriculares Bluetooth',
            'categoria_id' => 4
        ]);

        Subcategoria::create([
            'nombre' => 'Adaptadores de Audio',
            'categoria_id' => 4
        ]);

        Subcategoria::create([
            'nombre' => 'Altavoces Portátiles',
            'categoria_id' => 4
        ]);

        // Subcategorías para "Soportes y Monturas" (categoria_id = 5)
        Subcategoria::create([
            'nombre' => 'Soportes para Autos',
            'categoria_id' => 5
        ]);

        Subcategoria::create([
            'nombre' => 'Soportes de Escritorio',
            'categoria_id' => 5
        ]);

        Subcategoria::create([
            'nombre' => 'Anillos y Ganchos',
            'categoria_id' => 5
        ]);
    }
}
