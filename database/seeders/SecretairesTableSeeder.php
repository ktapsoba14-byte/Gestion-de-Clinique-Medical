<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SecretairesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('secretaires')->delete();
        
        \DB::table('secretaires')->insert(array (
            0 => 
            array (
                'id' => 1,
                'user_id' => 3,
                'service_id' => 1,
                'posteInterne' => 'Cardiographie',
                'created_at' => '2026-03-16 17:16:20',
                'updated_at' => '2026-03-16 17:16:20',
            ),
            1 => 
            array (
                'id' => 2,
                'user_id' => 6,
                'service_id' => 2,
                'posteInterne' => 'Pulmonogie',
                'created_at' => '2026-03-16 17:31:07',
                'updated_at' => '2026-03-16 17:31:07',
            ),
        ));
        
        
    }
}