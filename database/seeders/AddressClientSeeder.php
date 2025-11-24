<?php

namespace Database\Seeders;

use App\Models\AddressClient;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AddressClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        AddressClient::create([
            'nombre' => 'P.O. Box 735, 8729 Eu Street',
            'ciudad' => 'Santa Cruz De La Sierra',
            'departamento' => 'Santa Cruz',
            'pais' => 'Bolivia',
            'codigo_postal' => '00000',
            'id_client' => '6',
        ]);

        AddressClient::create([
            'nombre' => '628-7459 Aliquam Street',
            'ciudad' => 'Santa Cruz De La Sierra',
            'departamento' => 'Santa Cruz',
            'pais' => 'Bolivia',
            'codigo_postal' => '00000',
            'id_client' => '6',
        ]);

        AddressClient::create([
            'nombre' => '4224 Eleifend Ave',
            'ciudad' => 'Santa Cruz De La Sierra',
            'departamento' => 'Santa Cruz',
            'pais' => 'Bolivia',
            'codigo_postal' => '00000',
            'id_client' => '7',
        ]);

        AddressClient::create([
            'nombre' => 'P.O. Box 230, 3839 Class Street',
            'ciudad' => 'Santa Cruz De La Sierra',
            'departamento' => 'Santa Cruz',
            'pais' => 'Bolivia',
            'codigo_postal' => '00000',
            'id_client' => '7',
        ]);
    }
}
