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
        // 1. Categoria Menu
        Schema::create('categoria_menu', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre', 100);
            $table->integer('orden')->default(1);
            $table->integer('estatus')->default(1);
            $table->timestamps();
        });

        // 2. Ingrediente (Inventory)
        Schema::create('ingrediente', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre', 100);
            $table->string('unidad_medida', 20);
            $table->decimal('stock_actual', 10, 3)->default(0.000);
            $table->decimal('stock_minimo', 10, 3)->default(0.000);
            $table->decimal('costo_unitario', 10, 2)->default(0.00);
            $table->string('imagen', 255)->nullable();
            $table->integer('estatus')->default(1);
            $table->integer('es_porcion')->default(0);
            $table->integer('es_bebida')->default(0);
            $table->timestamps();
        });

        // 3. Plato
        Schema::create('plato', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('idCategoria');
            $table->string('nombre', 150);
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 10, 2);
            $table->decimal('costo', 10, 2)->default(0.00);
            $table->string('imagen', 255)->nullable();
            $table->integer('estatus')->default(1);
            $table->unsignedInteger('idCocina')->nullable();
            $table->integer('tiempo_coccion')->default(15);
            $table->string('opciones_preparacion', 255)->nullable();
            $table->unsignedInteger('idIngrediente')->nullable(); // Direct link for direct beverage discount
            $table->tinyInteger('mostrar_web')->default(1);
            $table->timestamps();

            // Foreign keys
            $table->foreign('idCategoria')->references('id')->on('categoria_menu')->onDelete('cascade');
            $table->foreign('idCocina')->references('id')->on('cocina')->onDelete('set null');
            $table->foreign('idIngrediente')->references('id')->on('ingrediente')->onDelete('set null');
        });

        // 4. Receta
        Schema::create('receta', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('idPlato');
            $table->unsignedInteger('idIngrediente');
            $table->decimal('cantidad', 10, 3);
            $table->timestamps();

            $table->foreign('idPlato')->references('id')->on('plato')->onDelete('cascade');
            $table->foreign('idIngrediente')->references('id')->on('ingrediente')->onDelete('cascade');
        });

        // 5. Contorno
        Schema::create('contorno', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre', 100);
            $table->decimal('precio', 10, 2)->default(0.00);
            $table->integer('estatus')->default(1);
            $table->timestamps();
        });

        // 6. Plato Contorno (pivot)
        Schema::create('plato_contorno', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('idPlato');
            $table->unsignedInteger('idContorno');
            $table->timestamps();

            $table->foreign('idPlato')->references('id')->on('plato')->onDelete('cascade');
            $table->foreign('idContorno')->references('id')->on('contorno')->onDelete('cascade');
        });

        // 7. Receta Contorno
        Schema::create('receta_contorno', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('idContorno');
            $table->unsignedInteger('idIngrediente');
            $table->decimal('cantidad', 10, 3);
            $table->timestamps();

            $table->foreign('idContorno')->references('id')->on('contorno')->onDelete('cascade');
            $table->foreign('idIngrediente')->references('id')->on('ingrediente')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receta_contorno');
        Schema::dropIfExists('plato_contorno');
        Schema::dropIfExists('contorno');
        Schema::dropIfExists('receta');
        Schema::dropIfExists('plato');
        Schema::dropIfExists('ingrediente');
        Schema::dropIfExists('categoria_menu');
    }
};
