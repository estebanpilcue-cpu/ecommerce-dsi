<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{ 
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = [
        'categoria_id',
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'imagen',
    ];

    // Relación N:1 -> Un producto pertenece a una categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    // Relación 1:N -> Un producto puede estar en muchos detalles de carrito
    public function carritoDetalles()
    {
        return $this->hasMany(CarritoDetalle::class, 'producto_id');
    }

    // Relación 1:N -> Un producto puede estar en muchos detalles de pedido
    public function pedidoDetalles()
    {
        return $this->hasMany(PedidoDetalle::class, 'producto_id');
    }
}
