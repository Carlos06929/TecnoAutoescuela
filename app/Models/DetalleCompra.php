<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetalleCompra extends Model
{
    use HasFactory;
    protected $table = 'detalle_compra';

    protected $fillable = [
        'idcompra',
        'idproducto',
        'idalmacen',
        'cantidad',
        'costo',
        'total',
    ];
}
