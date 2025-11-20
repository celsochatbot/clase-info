<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pedido extends Model
{
protected $fillable = ['cliente_id','producto_id','total','fecha','estatus'];

    //un pedido pertenece a un cliente
    public function cliente()
    {
        return $this->belongsTo(cliente::class);
    }
    public function pedidodetalles()
    {
        return $this ->hasmany(pedidodetalles::class);
    }
}
