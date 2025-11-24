<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Categoria::create([
            'nombre' => 'Fundas y Carcasas',
        ]);
        
        Categoria::create([
            'nombre' => 'Protectores de Pantalla',
        ]);
        
        Categoria::create([
            'nombre' => 'Carga y Energía',
        ]);
        
        Categoria::create([
            'nombre' => 'Audio',
        ]);
        
        Categoria::create([
            'nombre' => 'Soportes y Monturas',
        ]);
        
        Categoria::create([
            'nombre' => 'Conectividad',
        ]);
        
        Categoria::create([
            'nombre' => 'Fotografía y Video',
        ]);
        
        Categoria::create([
            'nombre' => 'Estilo y Personalización',
        ]);
        
        Categoria::create([
            'nombre' => 'Almacenamiento',
        ]);
        
        Categoria::create([
            'nombre' => 'Juegos y Entretenimiento',
        ]);
        
        Categoria::create([
            'nombre' => 'Seguridad',
        ]);
        
        Categoria::create([
            'nombre' => 'Limpieza y Mantenimiento',
        ]);
        
    }
}
