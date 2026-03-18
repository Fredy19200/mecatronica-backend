<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Shift;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        $turnos = ['Matutino', 'Vespertino', 'Nocturno'];

        foreach ($turnos as $nombre) {
            Shift::create(['name' => $nombre]);
        }
    }
}