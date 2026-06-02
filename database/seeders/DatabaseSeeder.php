<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Disable foreign key checks for seeding
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Clear existing records
        DB::table('userlevel')->truncate();
        DB::table('cocina')->truncate();
        DB::table('users')->truncate();
        DB::table('config_smtp')->truncate();
        DB::table('salon')->truncate();
        DB::table('mesa')->truncate();

        // 1. Seed userlevel (roles)
        DB::table('userlevel')->insert([
            ['id' => 1, 'nombreLevel' => 'ADMINISTRADOR', 'numeroLevel' => 1, 'estatus' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'nombreLevel' => 'MESERO', 'numeroLevel' => 2, 'estatus' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'nombreLevel' => 'COCINERO', 'numeroLevel' => 3, 'estatus' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'nombreLevel' => 'CAJERO', 'numeroLevel' => 4, 'estatus' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 2. Seed cocina (kitchen stations)
        DB::table('cocina')->insert([
            ['id' => 1, 'nombre' => 'Cocina Caliente', 'estatus' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'nombre' => 'Barra de Bebidas', 'estatus' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 3. Seed users
        DB::table('users')->insert([
            [
                'id' => 1,
                'nombre' => 'Administrador',
                'nombreUsuario' => 'ADMIN@VILLAEVENTOS.COM',
                'email' => 'admin@villaeventos.com',
                'password' => Hash::make('123456'),
                'userLevel' => 1,
                'image' => null,
                'ultimoLogin' => null,
                'idReferido' => 0,
                'confirmacion' => 1,
                'perfil' => 1,
                'estatus' => 1,
                'idCocina' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'nombre' => 'JUAN MESERO',
                'nombreUsuario' => 'JUAN@VILLAEVENTOS.COM',
                'email' => 'juan@villaeventos.com',
                'password' => Hash::make('123456'),
                'userLevel' => 2,
                'image' => null,
                'ultimoLogin' => null,
                'idReferido' => 0,
                'confirmacion' => 1,
                'perfil' => 1,
                'estatus' => 1,
                'idCocina' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'nombre' => 'PEDRO COCINERO',
                'nombreUsuario' => 'PEDRO@VILLAEVENTOS.COM',
                'email' => 'pedro@villaeventos.com',
                'password' => Hash::make('123456'),
                'userLevel' => 3,
                'image' => null,
                'ultimoLogin' => null,
                'idReferido' => 0,
                'confirmacion' => 1,
                'perfil' => 1,
                'estatus' => 1,
                'idCocina' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'nombre' => 'CARLOS BARTENDER',
                'nombreUsuario' => 'BARTENDER@VILLAEVENTOS.COM',
                'email' => 'bartender@villaeventos.com',
                'password' => Hash::make('123456'),
                'userLevel' => 3,
                'image' => null,
                'ultimoLogin' => null,
                'idReferido' => 0,
                'confirmacion' => 1,
                'perfil' => 1,
                'estatus' => 1,
                'idCocina' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'nombre' => 'Maria Cajera',
                'nombreUsuario' => 'maria@villaeventos.com',
                'email' => 'maria@villaeventos.com',
                'password' => Hash::make('123456'),
                'userLevel' => 4,
                'image' => null,
                'ultimoLogin' => null,
                'idReferido' => 0,
                'confirmacion' => 1,
                'perfil' => 1,
                'estatus' => 1,
                'idCocina' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 4. Seed config_smtp
        DB::table('config_smtp')->insert([
            ['key' => 'pedidos_online_activo', 'val' => '1', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'tarifa_delivery_km', 'val' => '1.50', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'restaurante_latitud', 'val' => '10.4806', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'restaurante_longitud', 'val' => '-68.5986', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'horario_apertura', 'val' => '12:00', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'horario_cierre', 'val' => '23:00', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 5. Seed salon
        DB::table('salon')->insert([
            ['id' => 1, 'nombre' => 'Salón Principal', 'descripcion' => 'Área interna con aire acondicionado', 'estatus' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'nombre' => 'Terraza Exterior', 'descripcion' => 'Mesas al aire libre', 'estatus' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 6. Seed mesa
        DB::table('mesa')->insert([
            ['id' => 1, 'idSalon' => 1, 'numero' => 'Mesa 1', 'capacidad' => 4, 'estado' => 1, 'estatus' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'idSalon' => 1, 'numero' => 'Mesa 2', 'capacidad' => 4, 'estado' => 1, 'estatus' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'idSalon' => 1, 'numero' => 'Mesa 3', 'capacidad' => 2, 'estado' => 1, 'estatus' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'idSalon' => 2, 'numero' => 'Mesa 10', 'capacidad' => 6, 'estado' => 1, 'estatus' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'idSalon' => 2, 'numero' => 'Mesa 11', 'capacidad' => 4, 'estado' => 1, 'estatus' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
