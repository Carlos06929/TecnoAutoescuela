<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetalleNotaVenta extends Model
{
    use HasFactory;

    protected $table = 'detalle_nota_venta';

    protected $fillable = [
        'cantidad',
        'precio',
        'producto_almacen_id',
        'nota_venta_id',
    ];

    public function producto()
    {
        return $this->belongsTo(ProductoAlmacen::class, 'producto_almacen_id');
    }

    public function notaventa()
    {
        return $this->belongsTo(NotaVenta::class, 'nota_venta_id');
    }
}
