<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ServicesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('services')->delete();
        
        \DB::table('services')->insert(array (
            0 => 
            array (
                'id' => 1,
                'nomService' => 'Cardiographie',
                'description' => 'Coeur',
                'created_at' => '2026-03-16 17:12:26',
                'updated_at' => '2026-03-16 17:12:26',
            ),
            1 => 
            array (
                'id' => 2,
                'nomService' => 'Pulmonogie',
                'description' => 'Poumon',
                'created_at' => '2026-03-16 17:12:33',
                'updated_at' => '2026-03-16 17:12:33',
            ),
            2 => 
            array (
                'id' => 3,
                'nomService' => 'Auditive',
                'description' => 'Oreille',
                'created_at' => '2026-03-16 17:12:44',
                'updated_at' => '2026-03-16 17:12:44',
            ),
        ));
        
        
    }
}