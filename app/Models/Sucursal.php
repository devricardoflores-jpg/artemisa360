<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sucursal extends Model
{
      protected $table = 'sucursales';

    protected $fillable = [
        'nombre',
        'codigo',
        'direccion',
        'telefono',
        'estado'
    ];

    // RELACIONES

    public function usuarios()
    {
        return $this->hasMany(User::class);
    }
}
