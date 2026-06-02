<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Proveedor
        Schema::create('proveedor', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre', 150);
            $table->string('contacto', 100)->nullable();
            $table->string('telefono', 20);
            $table->string('email', 100)->nullable();
            $table->string('direccion', 200)->nullable();
            $table->text('notas')->nullable();
            $table->integer('estatus')->default(1);
            $table->timestamps();
        });

        // 2. Compra
        Schema::create('compra', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('idProveedor');
            $table->unsignedBigInteger('idUsuario');
            $table->decimal('total', 10, 2);
            $table->string('nota', 200)->nullable();
            $table->dateTime('fecha');
            $table->timestamps();

            $table->foreign('idProveedor')->references('id')->on('proveedor')->onDelete('cascade');
            $table->foreign('idUsuario')->references('id')->on('users')->onDelete('cascade');
        });

        // 3. Detalle Compra
        Schema::create('detalle_compra', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('idCompra');
            $table->unsignedInteger('idIngrediente');
            $table->decimal('cantidad', 10, 3);
            $table->decimal('costo_unitario', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->timestamps();

            $table->foreign('idCompra')->references('id')->on('compra')->onDelete('cascade');
            $table->foreign('idIngrediente')->references('id')->on('ingrediente')->onDelete('cascade');
        });

        // 4. Movimiento Inventario
        Schema::create('movimiento_inventario', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('idIngrediente');
            $table->string('tipo', 20); // entrada, salida
            $table->decimal('cantidad', 10, 3);
            $table->string('motivo', 200)->nullable();
            $table->unsignedInteger('idPedido')->nullable();
            $table->dateTime('fecha');
            $table->timestamps();

            $table->foreign('idIngrediente')->references('id')->on('ingrediente')->onDelete('cascade');
            $table->foreign('idPedido')->references('id')->on('pedido')->onDelete('set null');
        });

        // 5. Procesamiento Inventario (Mise en Place)
        Schema::create('procesamiento_inventario', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('idIngredienteOrigen');
            $table->decimal('cantidadOrigen', 10, 3);
            $table->unsignedInteger('idIngredienteDestino');
            $table->decimal('cantidadDestino', 10, 3);
            $table->decimal('costoUnitarioOrigen', 10, 2);
            $table->decimal('costoUnitarioDestino', 10, 2);
            $table->unsignedBigInteger('idUsuario');
            $table->dateTime('fecha');
            $table->timestamps();

            $table->foreign('idIngredienteOrigen')->references('id')->on('ingrediente')->onDelete('cascade');
            $table->foreign('idIngredienteDestino')->references('id')->on('ingrediente')->onDelete('cascade');
            $table->foreign('idUsuario')->references('id')->on('users')->onDelete('cascade');
        });

        // 6. Cuenta por Cobrar
        Schema::create('cuenta_por_cobrar', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('idFactura');
            $table->decimal('monto_total', 10, 2);
            $table->decimal('monto_pagado', 10, 2)->default(0.00);
            $table->integer('estatus')->default(1); // 1 = Pendiente, 2 = Pagado
            $table->dateTime('fecha_creacion');
            $table->dateTime('fecha_pago')->nullable();
            $table->timestamps();

            $table->foreign('idFactura')->references('id')->on('factura')->onDelete('cascade');
        });

        // 7. Pago Cuenta por Cobrar
        Schema::create('pago_cuenta_cobrar', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('idCuenta');
            $table->decimal('monto', 10, 2);
            $table->string('metodo_pago', 50);
            $table->string('referencia', 100)->nullable();
            $table->dateTime('fecha');
            $table->text('nota')->nullable();
            $table->timestamps();

            $table->foreign('idCuenta')->references('id')->on('cuenta_por_cobrar')->onDelete('cascade');
        });

        // 8. Cierre Caja
        Schema::create('cierre_caja', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('idUsuario');
            $table->date('fecha');
            $table->decimal('total_efectivo', 10, 2)->default(0.00);
            $table->decimal('total_tarjeta', 10, 2)->default(0.00);
            $table->decimal('total_transferencia', 10, 2)->default(0.00);
            $table->decimal('total_mixto', 10, 2)->default(0.00);
            $table->decimal('total_general', 10, 2)->default(0.00);
            $table->integer('total_facturas')->default(0);
            $table->integer('cerrado')->default(0);
            $table->dateTime('fecha_cierre')->nullable();
            $table->timestamps();

            $table->unique('fecha');
            $table->foreign('idUsuario')->references('id')->on('users')->onDelete('cascade');
        });

        // 9. Cierre Turno Cocina
        Schema::create('cierre_turno_cocina', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('idUsuario');
            $table->unsignedInteger('idCocina');
            $table->date('fecha');
            $table->integer('platos_preparados')->default(0);
            $table->decimal('tiempo_promedio', 5, 2)->default(0.00);
            $table->integer('platos_retrasados')->default(0);
            $table->integer('mermas_cantidad')->default(0);
            $table->decimal('mermas_costo', 10, 2)->default(0.00);
            $table->integer('insumos_procesados')->default(0);
            $table->integer('cerrado')->default(0);
            $table->dateTime('fecha_cierre')->nullable();
            $table->timestamps();

            $table->unique(['idCocina', 'fecha']);
            $table->foreign('idUsuario')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('idCocina')->references('id')->on('cocina')->onDelete('cascade');
        });

        // 10. Tasa Dia
        Schema::create('tasa_dia', function (Blueprint $table) {
            $table->increments('id');
            $table->decimal('tasa', 10, 2);
            $table->date('fecha');
            $table->integer('estatus')->default(1);
            $table->timestamps();
        });

        // 11. Config SMTP
        Schema::create('config_smtp', function (Blueprint $table) {
            $table->string('key', 50)->primary();
            $table->text('val')->nullable();
            $table->timestamps();
        });

        // 12. Bitacora
        Schema::create('bitacora', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('idUsuario');
            $table->string('nombreUsuario', 100);
            $table->integer('userLevel');
            $table->string('accion', 200);
            $table->string('modulo', 50);
            $table->text('detalle');
            $table->string('ip', 50);
            $table->dateTime('fecha');
            $table->timestamps();

            $table->foreign('idUsuario')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bitacora');
        Schema::dropIfExists('config_smtp');
        Schema::dropIfExists('tasa_dia');
        Schema::dropIfExists('cierre_turno_cocina');
        Schema::dropIfExists('cierre_caja');
        Schema::dropIfExists('pago_cuenta_cobrar');
        Schema::dropIfExists('cuenta_por_cobrar');
        Schema::dropIfExists('procesamiento_inventario');
        Schema::dropIfExists('movimiento_inventario');
        Schema::dropIfExists('detalle_compra');
        Schema::dropIfExists('compra');
        Schema::dropIfExists('proveedor');
    }
};
