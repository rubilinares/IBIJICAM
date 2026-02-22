<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModuloSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('modulos')->insert([
            ['modulo' => 'Ventilación', 'categoria_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['modulo' => 'Iluminación', 'categoria_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['modulo' => 'Sistema de Riego', 'categoria_id' => 1, 'created_at' => now(), 'updated_at' => now()]
        ]);

        DB::table('modulos')->insert([
            ['modulo' => 'Invernaderos', 'categoria_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['modulo' => 'Cultivos', 'categoria_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['modulo' => 'Camas', 'categoria_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['modulo' => 'Sensores', 'categoria_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['modulo' => 'Dispositivos Inteligentes', 'categoria_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['modulo' => 'Camas Sensores', 'categoria_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['modulo' => 'Cultivos Camas', 'categoria_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['modulo' => 'Lecturas de Sensores', 'categoria_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['modulo' => 'Historial de Dispositivos Inteligentes', 'categoria_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['modulo' => 'Estados', 'categoria_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['modulo' => 'Tipos de Cultivos', 'categoria_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['modulo' => 'Tipos de Sensores', 'categoria_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['modulo' => 'Tipos de Dispositivos Inteligentes', 'categoria_id' => 2, 'created_at' => now(), 'updated_at' => now()]
        ]);

        DB::table('modulos')->insert([
            ['modulo' => 'Usuarios', 'categoria_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['modulo' => 'Roles', 'categoria_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['modulo' => 'Permisos', 'categoria_id' => 3, 'created_at' => now(), 'updated_at' => now()]
        ]);
    }
}
