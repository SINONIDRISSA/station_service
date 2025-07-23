<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->delete();
        DB::table('role_user')->delete();
        $superadmin = User::create([
            'user_creator_id' => 1,
            'secteur_id' => 1,
            'name' => 'SUPERADMIN',
            'firstname' => 'Superadmin',
            'birthdate' =>NULL,
            'telephone' => '56565656',
            'image' =>NULL,
            'sexe' =>'masculin',
            'online' =>'oui',
            'email' => 'superadmin@superadmin.com',
            'actif' => '1',
            'password' => Hash::make('password')
        ]);


        $gerant = User::create([
            'user_creator_id' => 1,
            'secteur_id' => 1,
            'name' => 'KABORE',
            'firstname' => 'Augustine',
            'birthdate' =>NULL,
            'telephone' => '23524163',
            'image' => NULL,
            'sexe' => 'feminin',
            'online' => 'non',
            'email' => 'kabore@kabore.com',
            'actif' => '1',
            'password' => Hash::make('password')
        ]);



        $adminSuperRole = Role::where('name','superadmin')->first();
        $gerantRole = Role::where('name','gerant')->first();

        $superadmin->roles()->attach($adminSuperRole);
        $gerant->roles()->attach($gerantRole);
    }
}
