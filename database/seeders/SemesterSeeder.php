<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Semester;

class SemesterSeeder extends Seeder
{
    public function run(): void
    {
        $semestres = [
            'Primer Semestre', 'Segundo Semestre', 'Tercer Semestre',
            'Cuarto Semestre', 'Quinto Semestre', 'Sexto Semestre',
            'Séptimo Semestre', 'Octavo Semestre', 'Noveno Semestre'
        ];

        foreach ($semestres as $nombre) {
            Semester::create(['name' => $nombre]);
        }
    }
}