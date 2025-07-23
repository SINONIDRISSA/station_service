<?php

namespace Database\Seeders;

use App\Models\Secteur;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SecteurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Secteur::query()->delete();

        Secteur::create([
            'creatore_user_id'=>1,
            'nom' =>'Nagrin',
            'actif' =>'actif'
        ]);


        Secteur::create([
           'creatore_user_id'=>1,
            'nom' =>'SIAO',
            'actif' =>'actif'
        ]);
    }
}
