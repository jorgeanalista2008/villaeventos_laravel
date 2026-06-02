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
        // 1. Create userlevel (roles) table
        Schema::create('userlevel', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombreLevel', 50)->nullable();
            $table->integer('numeroLevel')->nullable();
            $table->integer('estatus')->default(1);
            $table->timestamps();
        });

        // 2. Create cocina (kitchen stations) table
        Schema::create('cocina', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre', 100);
            $table->integer('estatus')->default(1);
            $table->timestamps();
        });

        // 3. Create users table
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('nombreUsuario', 50)->unique();
            $table->string('email')->nullable()->unique();
            $table->string('password');
            $table->unsignedInteger('userLevel');
            $table->string('image', 255)->nullable();
            $table->dateTime('ultimoLogin')->nullable();
            $table->integer('idReferido')->default(0);
            $table->integer('confirmacion')->default(1);
            $table->integer('perfil')->default(1);
            $table->integer('estatus')->default(1);
            $table->unsignedInteger('idCocina')->nullable();
            $table->rememberToken();
            $table->timestamps();

            // Foreign keys
            $table->foreign('userLevel')->references('id')->on('userlevel')->onDelete('cascade');
            $table->foreign('idCocina')->references('id')->on('cocina')->onDelete('set null');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('cocina');
        Schema::dropIfExists('userlevel');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
