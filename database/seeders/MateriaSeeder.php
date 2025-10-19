<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Legislla\Materia;

class MateriaSeeder extends Seeder
{
    public function run(): void
    {
        Materia::factory()->count(10)->create();
    }
}
