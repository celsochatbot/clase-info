<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Productos extends Model
{
    protected $fillable =['nombre','precio','foto','estatus'];
    public function pedidodetalle()
    {
        return $this->hasmany(pedidodetalle::class);
    }
}
