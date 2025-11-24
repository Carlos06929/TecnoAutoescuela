<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AddressClient extends Model
{
    use HasFactory;

    protected $table = 'direccion';

    protected $fillable = [
        'nombre',
        'ciudad',
        'departamento',
        'pais',
        'codigo_postal',
        'id_client',
    ];
}
