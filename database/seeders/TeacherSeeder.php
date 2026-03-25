<?php

namespace Database\Seeders;

use App\Models\Teacher;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = [
            ['name' => 'Ing. Ricardo Guevara', 'email' => 'rguevara@uce.edu.ec'],
            ['name' => 'Dra. Elena Vizcaíno', 'email' => 'evizcaino@uce.edu.ec'],
            ['name' => 'Mgs. Carlos Rodríguez', 'email' => 'crodriguez@uce.edu.ec'],
            ['name' => 'Ing. Patricia Méndez', 'email' => 'pmendez@uce.edu.ec'],
        ];

        foreach ($teachers as $t) {
            Teacher::create($t);
        }
    }
}