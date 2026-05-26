<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';

    protected $fillable = [

        'categoria_id',
        'marca_id',
        'unidad_medida_id',

        'nombre',
        'slug',
        'sku',
        'codigo_barras',
        'codigo_qr',
        'descripcion',

        'precio_compra',
        'precio_venta',

        'stock_minimo',
        'stock_actual',

        'tiene_igv',

        'imagen',
        'estado'

    ];

    // RELACIONES

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class);
    }

    public function unidad()
    {
        return $this->belongsTo(
            UnidadMedida::class,
            'unidad_medida_id'
        );
    }

    public function imagenes()
    {
        return $this->hasMany(
            ProductoImagen::class
        );
    }

    public function sucursales()
    {
        return $this->belongsToMany(
            Sucursal::class,
            'producto_sucursal'
        )->withPivot('stock');
    }
}