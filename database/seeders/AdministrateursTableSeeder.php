<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AdministrateursTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('administrateurs')->delete();
        
        \DB::table('administrateurs')->insert(array (
            0 => 
            array (
                'id' => 1,
                'user_id' => 1,
                'niveau_acces' => '0',
                'created_at' => '2026-03-16 17:10:06',
                'updated_at' => '2026-03-16 17:10:06',
            ),
        ));
        
        
    }
}