<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {

            $table->id();

            // RELACIONES

            $table->foreignId('categoria_id')
                ->constrained('categorias');

            $table->foreignId('marca_id')
                ->constrained('marcas');

            $table->foreignId('unidad_medida_id')
                ->constrained('unidades_medida');

            // DATOS PRODUCTO

            $table->string('nombre');

            $table->string('slug')
                ->unique();

            $table->string('sku')
                ->unique();

            $table->string('codigo_barras')
                ->unique()
                ->nullable();

            $table->string('codigo_qr')
                ->nullable();

            $table->text('descripcion')
                ->nullable();

            // PRECIOS

            $table->decimal(
                'precio_compra',
                10,
                2
            )->default(0);

            $table->decimal(
                'precio_venta',
                10,
                2
            )->default(0);

            // STOCK

            $table->integer('stock_minimo')
                ->default(0);

            $table->integer('stock_actual')
                ->default(0);

            // IMPUESTOS

            $table->boolean('tiene_igv')
                ->default(1);

            // IMAGEN PRINCIPAL

            $table->string('imagen')
                ->nullable();

            // ESTADO

            $table->boolean('estado')
                ->default(1);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};