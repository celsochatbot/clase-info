<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pedidodetalle extends Model
{
    protected $fillable = [
        'pedido_id',
        'producto_id',
        'nombre',
        'precio',
        'cantidad',
        'subtotal'];
        public function pedido()
        {
            return $this->belongsTo(pedido::class);
        }
        public function productos()
        {
            return $this->belongsTo(producto::class);
        }
    //
}
