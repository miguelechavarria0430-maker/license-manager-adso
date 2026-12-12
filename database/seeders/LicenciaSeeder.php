<?php

namespace Database\Seeders;

use App\Models\Licencia;
use Illuminate\Database\Seeder;

class LicenciaSeeder extends Seeder
{
    public function run(): void
    {
        Licencia::factory()->count(50)->create();
    }
}