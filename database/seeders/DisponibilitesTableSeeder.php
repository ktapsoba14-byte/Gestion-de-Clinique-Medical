<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DisponibilitesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('disponibilites')->delete();
        
        \DB::table('disponibilites')->insert(array (
            0 => 
            array (
                'id' => 1,
                'medecin_id' => 2,
                'jour' => '2026-03-19',
                'heureDebut' => '21:35',
                'heureFin' => '21:37',
                'estLibre' => 0,
                'created_at' => '2026-03-16 18:37:04',
                'updated_at' => '2026-03-17 10:02:21',
            ),
        ));
        
        
    }
}