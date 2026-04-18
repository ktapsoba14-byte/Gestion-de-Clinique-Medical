<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('users')->delete();
        
        \DB::table('users')->insert(array (
            0 => 
            array (
                'id' => 1,
                'first_name' => 'Kiswindsida Ghislain Kévin',
                'last_name' => 'TAPSOBA',
                'role' => 'administrateur',
                'email' => 'ktapsoba14@gmail.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$M7YwKzeF8lYnMEf3k25QZ.cPUfJoRXkjT6/fwJzYS0yTVcAYQsTbO',
                'remember_token' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'created_at' => '2026-03-16 17:10:02',
                'updated_at' => '2026-03-16 17:11:13',
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'two_factor_confirmed_at' => NULL,
            ),
            1 => 
            array (
                'id' => 2,
                'first_name' => 'Kiswindsida Ghislain Kévin',
                'last_name' => 'TAPSOBA',
                'role' => 'medecin',
                'email' => 'ktapsoba15@gmail.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$Mn8w7qmOEMUqTiq52l8iIu3OrSuU1gN1VjEUjfm.aFAVCvPbDBBIG',
                'remember_token' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'created_at' => '2026-03-16 17:14:22',
                'updated_at' => '2026-03-16 17:15:01',
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'two_factor_confirmed_at' => NULL,
            ),
            2 => 
            array (
                'id' => 3,
                'first_name' => 'Kiswindsida Ghislain Kévin',
                'last_name' => 'TAPSOBA',
                'role' => 'secretaire',
                'email' => 'ktapsoba16@gmail.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$AqtwVrQO2x4mOwoUQxsX2uhnVk7g3uBIrFXMfep7rEGw8Ez/Mt7PO',
                'remember_token' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'created_at' => '2026-03-16 17:16:16',
                'updated_at' => '2026-03-16 17:17:10',
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'two_factor_confirmed_at' => NULL,
            ),
            3 => 
            array (
                'id' => 4,
                'first_name' => 'TAPSOBA',
                'last_name' => 'Kiswindsida Ghislain Kévin',
                'role' => 'patient',
                'email' => 'ktapsoba@gmail.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$2XSiIq38Ds5bHQYgG/bcku/3Atp2..DQs5mLu1mFMJG4j6m0cVuyu',
                'remember_token' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'created_at' => '2026-03-16 17:17:38',
                'updated_at' => '2026-03-16 17:17:38',
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'two_factor_confirmed_at' => NULL,
            ),
            4 => 
            array (
                'id' => 5,
                'first_name' => 'Kiswindsida Ghislain Kévin',
                'last_name' => 'TAPSOBA',
                'role' => 'medecin',
                'email' => 'ktapsoba10@gmail.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$wkMVNQr5nmeYkD8.doHs7uj1LSzZY2KgNTr3WgPMc/hN9kfgXs36y',
                'remember_token' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'created_at' => '2026-03-16 17:26:04',
                'updated_at' => '2026-03-16 17:26:04',
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'two_factor_confirmed_at' => NULL,
            ),
            5 => 
            array (
                'id' => 6,
                'first_name' => 'Kiswindsida Ghislain Kévin',
                'last_name' => 'TAPSOBA',
                'role' => 'secretaire',
                'email' => 'ktapsoba11@gmail.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$aCG//j9ZILL3qeBgs7sKt.XVyTCrMzcwF41tVWvvhXOZVBOmkYupa',
                'remember_token' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'created_at' => '2026-03-16 17:31:07',
                'updated_at' => '2026-03-16 17:31:07',
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'two_factor_confirmed_at' => NULL,
            ),
        ));
        
        
    }
}