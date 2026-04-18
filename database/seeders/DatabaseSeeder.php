<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        /*User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);*/
        // 1. D'abord les services et les utilisateurs de base
        $this->call(ServicesTableSeeder::class);
        $this->call(UsersTableSeeder::class);

        // 2. Ensuite les acteurs qui dépendent des précédents
        $this->call(AdministrateursTableSeeder::class);
        $this->call(MedecinsTableSeeder::class);
        $this->call(SecretairesTableSeeder::class);
        $this->call(PatientsTableSeeder::class);
        $this->call(DisponibilitesTableSeeder::class);
        $this->call(RendezVousesTableSeeder::class);
    }
}
