<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleCarrito extends Model
{
  use HasFactory;

  protected $table = 'detalle_carrito';

  protected $fillable = [
    'cantidad',
    'precio',
    'carrito_id',
    'producto_almacen_id'
  ];

  public function producto()
  {
    return $this->belongsTo(ProductoAlmacen::class, 'producto_almacen_id');
  }

  public function carrito()
  {
    return $this->belongsTo(Carrito::class, 'carrito_id');
  }
}
