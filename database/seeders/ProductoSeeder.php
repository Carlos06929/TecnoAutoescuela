<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Producto::create([
            'nombre' => 'Funda Transparente para iPhone',
            'descripcion' => 'Funda transparente resistente a impactos para modelos de iPhone.',
            'precio' => 0.01,
            'imagen' => 'productos/1.jpg',
            'url' => 'https://bucket-tecno-celulares.s3.amazonaws.com/productos/1.jpg',
            'subcategoria_id' => 1,
            'promocion_id' => 1
        ]);
        
        Producto::create([
            'nombre' => 'Protector de Pantalla Hidrogel',
            'descripcion' => 'Protector de pantalla flexible y autoadhesivo para mayor durabilidad.',
            'precio' => 0.01,
            'imagen' => 'productos/2.png',
            'url' => 'https://bucket-tecno-celulares.s3.amazonaws.com/productos/2.png',
            'subcategoria_id' => 2,
            'promocion_id' => 2
        ]);
        
        Producto::create([
            'nombre' => 'Power Bank 20,000mAh',
            'descripcion' => 'Batería portátil de alta capacidad con puertos USB y USB-C.',
            'precio' => 0.01,
            'imagen' => 'productos/3.jpg',
            'url' => 'https://bucket-tecno-celulares.s3.amazonaws.com/productos/3.jpg',
            'subcategoria_id' => 3,
            'promocion_id' => 1
        ]);
        
        Producto::create([
            'nombre' => 'Auriculares Bluetooth',
            'descripcion' => 'Auriculares inalámbricos con calidad de sonido superior.',
            'precio' => 0.01,
            'imagen' => 'productos/4.jpg',
            'url' => 'https://bucket-tecno-celulares.s3.amazonaws.com/productos/4.jpg',
            'subcategoria_id' => 4,
            'promocion_id' => 2
        ]);
        
        Producto::create([
            'nombre' => 'Soporte para Auto Magnético',
            'descripcion' => 'Soporte universal para auto con imán de alta resistencia.',
            'precio' => 0.01,
            'imagen' => 'productos/5.jpg',
            'url' => 'https://bucket-tecno-celulares.s3.amazonaws.com/productos/5.jpg',
            'subcategoria_id' => 5,
            'promocion_id' => 1
        ]);
        
        Producto::create([
            'nombre' => 'Adaptador OTG USB-C',
            'descripcion' => 'Conecta dispositivos USB a tu celular con este adaptador OTG.',
            'precio' => 0.01,
            'imagen' => 'productos/6.jpg',
            'url' => 'https://bucket-tecno-celulares.s3.amazonaws.com/productos/6.jpg',
            'subcategoria_id' => 6,
            'promocion_id' => 3
        ]);
        
        Producto::create([
            'nombre' => 'Anillo de Luz LED',
            'descripcion' => 'Anillo de luz ideal para selfies y grabaciones de video.',
            'precio' => 0.01,
            'imagen' => 'productos/7.jpg',
            'url' => 'https://bucket-tecno-celulares.s3.amazonaws.com/productos/7.jpg',
            'subcategoria_id' => 7,
            'promocion_id' => 1
        ]);
        
        Producto::create([
            'nombre' => 'Tarjeta SD 128GB',
            'descripcion' => 'Tarjeta de almacenamiento SD con alta velocidad de transferencia.',
            'precio' => 0.01,
            'imagen' => 'productos/8.png',
            'url' => 'https://bucket-tecno-celulares.s3.amazonaws.com/productos/8.png',
            'subcategoria_id' => 9,
            'promocion_id' => 2
        ]);
        
        Producto::create([
            'nombre' => 'Mandos Bluetooth para Juegos',
            'descripcion' => 'Controlador Bluetooth compatible con múltiples dispositivos.',
            'precio' => 0.01,
            'imagen' => 'productos/9.jpg',
            'url' => 'https://bucket-tecno-celulares.s3.amazonaws.com/productos/9.jpg',
            'subcategoria_id' => 10,
            'promocion_id' => 1
        ]);
        
        Producto::create([
            'nombre' => 'Candado de Huella Digital',
            'descripcion' => 'Candado inteligente con lector de huellas para mayor seguridad.',
            'precio' => 0.01,
            'imagen' => 'productos/10.jpg',
            'url' => 'https://bucket-tecno-celulares.s3.amazonaws.com/productos/10.jpg',
            'subcategoria_id' => 11,
            'promocion_id' => 1
        ]);
        
        Producto::create([
            'nombre' => 'Paño de Limpieza para Pantallas',
            'descripcion' => 'Paños de microfibra ideales para limpiar pantallas de dispositivos.',
            'precio' => 0.01,
            'imagen' => 'productos/11.jpg',
            'url' => 'https://bucket-tecno-celulares.s3.amazonaws.com/productos/11.jpg',
            'subcategoria_id' => 12,
            'promocion_id' => 2
        ]);
        
        Producto::create([
            'nombre' => 'Cable HDMI 2.0',
            'descripcion' => 'Cable HDMI de alta velocidad para video 4K.',
            'precio' => 0.01,
            'imagen' => 'productos/12.jpg',
            'url' => 'https://bucket-tecno-celulares.s3.amazonaws.com/productos/12.jpg',
            'subcategoria_id' => 6,
            'promocion_id' => 1
        ]);
        
        Producto::create([
            'nombre' => 'Altavoz Bluetooth Portátil',
            'descripcion' => 'Altavoz compacto con sonido de alta calidad.',
            'precio' => 0.01,
            'imagen' => 'productos/13.jpg',
            'url' => 'https://bucket-tecno-celulares.s3.amazonaws.com/productos/13.jpg',
            'subcategoria_id' => 4,
            'promocion_id' => 2
        ]);
        
        Producto::create([
            'nombre' => 'Sticker Decorativo para Celular',
            'descripcion' => 'Stickers para personalizar tu celular.',
            'precio' => 0.01,
            'imagen' => 'productos/14.jpg',
            'url' => 'https://bucket-tecno-celulares.s3.amazonaws.com/productos/14.jpg',
            'subcategoria_id' => 8,
            'promocion_id' => 3
        ]);
        
        Producto::create([
            'nombre' => 'Funda Antigolpes para Samsung',
            'descripcion' => 'Funda resistente para proteger tu Samsung Galaxy.',
            'precio' => 0.01,
            'imagen' => 'productos/15.jpg',
            'url' => 'https://bucket-tecno-celulares.s3.amazonaws.com/productos/15.jpg',
            'subcategoria_id' => 1,
            'promocion_id' => 2
        ]);
        
    }
}
