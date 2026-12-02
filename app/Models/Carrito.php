<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrito extends Model
{   use HasFactory;

    protected $table = 'carritos';

    protected $fillable = [
        'usuario_id',
    ];

    // Relación 1:1 -> El carrito pertenece a un usuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    // Relación 1:N -> Un carrito tiene muchos detalles (productos agregados)
    public function detalles()
    {
        return $this->hasMany(CarritoDetalle::class, 'carrito_id');
    }
}
