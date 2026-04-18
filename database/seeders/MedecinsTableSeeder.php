<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MedecinsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('medecins')->delete();
        
        \DB::table('medecins')->insert(array (
            0 => 
            array (
                'id' => 1,
                'user_id' => 2,
                'service_id' => 1,
                'specialite' => 'Cardiographie',
                'matricule' => 'B147852369',
                'role' => 'medecin',
                'created_at' => '2026-03-16 17:14:25',
                'updated_at' => '2026-03-16 17:14:25',
            ),
            1 => 
            array (
                'id' => 2,
                'user_id' => 5,
                'service_id' => 1,
                'specialite' => 'Cardiographie',
                'matricule' => 'B147852369',
                'role' => 'medecin',
                'created_at' => '2026-03-16 17:26:04',
                'updated_at' => '2026-03-16 17:26:04',
            ),
        ));
        
        
    }
}