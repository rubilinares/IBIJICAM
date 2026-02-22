<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Categoria::create(['id' => 1, 'categoria' => 'Menu IoT']);
        Categoria::create(['id' => 2, 'categoria' => 'Tablas']);
        Categoria::create(['id' => 3, 'categoria' => 'Seguridad']);
    }
}
