<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kardex extends Model
{
    protected $table = 'kardex';

    protected $fillable = [

        'producto_id',

        'sucursal_id',

        'tipo',

        'cantidad',

        'precio',

        'stock_anterior',

        'stock_nuevo',

        'detalle'

    ];
}