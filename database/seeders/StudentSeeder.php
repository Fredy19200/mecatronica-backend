<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $students = [
        ['name' => 'Kevin Naula', 'email' => 'knaula@uce.edu.ec'],
        ['name' => 'Anthony Vaca', 'email' => 'avaca@uce.edu.ec'],
        ['name' => 'Micaela Paredes', 'email' => 'mparedes@uce.edu.ec'],
        ['name' => 'Justin Cevallos', 'email' => 'jcevallos@uce.edu.ec'],
    ];

    foreach ($students as $s) {
        \App\Models\Student::create($s);
    }
}
}
