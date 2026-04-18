<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RendezVousesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('rendez_vouses')->delete();
        
        \DB::table('rendez_vouses')->insert(array (
            0 => 
            array (
                'id' => 1,
                'patient_id' => 1,
                'medecin_id' => 2,
                'disponibilite_id' => 1,
                'dateHeure' => '2026-03-19 21:35',
                'statut' => 'en_attente',
                'motif' => 'Consultation',
                'created_at' => '2026-03-17 10:02:21',
                'updated_at' => '2026-03-17 10:02:21',
            ),
        ));
        
        
    }
}