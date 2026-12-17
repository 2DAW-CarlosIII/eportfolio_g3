<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\TareaSeeder;
use Database\Seeders\EvidenciaSeeder;
use Database\Seeders\FamiliaProfesionalSeeder;
use Database\Seeders\CicloFormativoSeeder;
use Database\Seeders\ModuloFormativoSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            TareaSeeder::class,
            EvidenciaSeeder::class,
            FamiliaProfesionalSeeder::class,
            CicloFormativoSeeder::class,
            ModuloFormativoSeeder::class,
            MatriculaSeeder::class,
        ]);
    }
}
