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
        // 1. Salon
        Schema::create('salon', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre', 100);
            $table->text('descripcion')->nullable();
            $table->integer('estatus')->default(1);
            $table->timestamps();
        });

        // 2. Mesa
        Schema::create('mesa', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('idSalon');
            $table->string('numero', 20);
            $table->integer('capacidad');
            $table->integer('estado')->default(1); // 1 = Libre, 2 = Ocupada
            $table->integer('estatus')->default(1);
            $table->timestamps();

            $table->foreign('idSalon')->references('id')->on('salon')->onDelete('cascade');
        });

        // 3. Cliente
        Schema::create('cliente', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre', 100);
            $table->string('telefono', 20);
            $table->string('email', 100)->nullable();
            $table->string('direccion', 200)->nullable();
            $table->text('notas')->nullable();
            $table->dateTime('fecha_registro')->useCurrent();
            $table->integer('estatus')->default(1);
            $table->string('password', 255)->nullable();
            $table->string('latitud', 50)->nullable();
            $table->string('longitud', 50)->nullable();
            $table->string('recovery_token', 100)->nullable();
            $table->dateTime('recovery_token_expiry')->nullable();
            $table->timestamps();
        });

        // 4. Pedido
        Schema::create('pedido', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('idMesa');
            $table->unsignedBigInteger('idMesero');
            $table->unsignedInteger('idCliente')->nullable();
            $table->integer('estatus')->default(1); // 1=Pendiente, 2=En Cocina, 3=Listo, 4=Servido, 5=Pagado, 0=Cancelado
            $table->decimal('total', 10, 2)->default(0.00);
            $table->string('nota', 200)->nullable();
            $table->dateTime('fecha');
            $table->dateTime('fecha_edicion')->nullable();
            $table->string('motivo_cancelacion', 255)->nullable();
            $table->string('latitud', 50)->nullable();
            $table->string('longitud', 50)->nullable();
            $table->decimal('costo_delivery', 10, 2)->default(0.00);
            $table->timestamps();

            $table->foreign('idMesa')->references('id')->on('mesa')->onDelete('cascade');
            $table->foreign('idMesero')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('idCliente')->references('id')->on('cliente')->onDelete('set null');
        });

        // 5. Detalle Pedido
        Schema::create('detalle_pedido', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('idPedido');
            $table->unsignedInteger('idPlato');
            $table->integer('cantidad');
            $table->decimal('precio_unitario', 10, 2);
            $table->string('nota', 200)->nullable();
            $table->integer('estatus')->default(1); // 1=Por cocinar, 2=En cocina, 3=Listo, 4=Servido
            $table->dateTime('fecha_preparacion')->nullable();
            $table->dateTime('fecha_listo')->nullable();
            $table->unsignedBigInteger('idCocinero')->nullable();
            $table->timestamps();

            $table->foreign('idPedido')->references('id')->on('pedido')->onDelete('cascade');
            $table->foreign('idPlato')->references('id')->on('plato')->onDelete('cascade');
            $table->foreign('idCocinero')->references('id')->on('users')->onDelete('set null');
        });

        // 6. Detalle Pedido Contorno
        Schema::create('detalle_pedido_contorno', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('idDetallePedido');
            $table->unsignedInteger('idContorno');
            $table->integer('cantidad');
            $table->decimal('precio_unitario', 10, 2)->default(0.00);
            $table->timestamps();

            $table->foreign('idDetallePedido')->references('id')->on('detalle_pedido')->onDelete('cascade');
            $table->foreign('idContorno')->references('id')->on('contorno')->onDelete('cascade');
        });

        // 7. Factura
        Schema::create('factura', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('idPedido');
            $table->unsignedBigInteger('idCajero');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('impuesto', 10, 2)->default(0.00);
            $table->decimal('total', 10, 2);
            $table->decimal('descuento', 10, 2)->default(0.00);
            $table->string('metodo_pago', 30); // efectivo, tarjeta, pago_movil, mixto, credito
            $table->dateTime('fecha');
            $table->string('nombre_cliente', 150)->nullable();
            $table->string('documento_cliente', 50)->nullable();
            $table->string('direccion_cliente', 255)->nullable();
            $table->string('telefono_cliente', 50)->nullable();
            $table->decimal('tasa', 10, 4)->nullable();
            $table->string('email_cliente', 150)->nullable();
            $table->timestamps();

            $table->foreign('idPedido')->references('id')->on('pedido')->onDelete('cascade');
            $table->foreign('idCajero')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factura');
        Schema::dropIfExists('detalle_pedido_contorno');
        Schema::dropIfExists('detalle_pedido');
        Schema::dropIfExists('pedido');
        Schema::dropIfExists('cliente');
        Schema::dropIfExists('mesa');
        Schema::dropIfExists('salon');
    }
};
