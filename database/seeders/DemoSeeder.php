<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\User;


class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'=>'Admin',
            'email'=>'admintest@gmail.com',
            'role'=>'admin',
            'password'=>bcrypt('admin123')
        ]);

        $medecin = User::create([
            'name'=> 'Dr. Alpha',
            'email'=> 'medecin@test.com',
            'password'=> bcrypt('password')
        ]);

         Service::create([
            'titre'=>'Consultation Generale',
            'description'=>'Consultation de base',
            'prix'=>15000,
            'duree'=>30,
            'statut'=>'actif',
            'medecin_id'=>$medecin->id
        ]);
    }
}
