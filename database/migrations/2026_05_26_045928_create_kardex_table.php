<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kardex', function (Blueprint $table) {

            $table->id();

            $table->foreignId('producto_id')
                ->constrained('productos');

            $table->foreignId('sucursal_id')
                ->constrained('sucursales');

            $table->enum('tipo', [

                'COMPRA',
                'VENTA',
                'AJUSTE',
                'TRASLADO',
                'DEVOLUCION'

            ]);

            $table->integer('cantidad');

            $table->decimal(
                'precio',
                10,
                2
            )->default(0);

            $table->integer('stock_anterior');

            $table->integer('stock_nuevo');

            $table->text('detalle')
                ->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kardex');
    }
};