<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PatientsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('patients')->delete();
        
        \DB::table('patients')->insert(array (
            0 => 
            array (
                'id' => 1,
                'user_id' => 4,
                'phone' => 75338507,
                'date_naissance' => '2026-02-26',
                'role' => 'patient',
                'created_at' => '2026-03-16 17:17:38',
                'updated_at' => '2026-03-16 17:17:38',
            ),
        ));
        
        
    }
}