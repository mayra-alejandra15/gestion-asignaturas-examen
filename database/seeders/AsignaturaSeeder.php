<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Asignatura;

class AsignaturaSeeder extends Seeder
{
    public function run(): void
    {
        Asignatura::create(['nombre' => 'Redes', 'nivel' => 4]);
        Asignatura::create(['nombre' => 'Desarrollo de software', 'nivel' => 6]);
        Asignatura::create(['nombre' => 'Programación', 'nivel' => 1]);
        Asignatura::create(['nombre' => 'Bases de Datos', 'nivel' => 2]);
    }
}