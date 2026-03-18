<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
{
    // 1. Primero creamos lo básico (Semestre y Turno)
    $semester = \App\Models\Semester::firstOrCreate(['name' => '1er Semestre']);
    $shift = \App\Models\Shift::firstOrCreate(['name' => 'Mañana']);

    // 2. Ahora sí creamos el proyecto usando los IDs de lo que acabamos de crear
    \App\Models\Project::create([
        'title' => 'Brazo Robótico Mecatrónico',
        'description' => 'Un proyecto de automatización industrial.',
        'semester_id' => $semester->id,
        'shift_id' => $shift->id
    ]);

    $this->command->info("Proyecto, Semestre y Turno creados con éxito.");
}
}