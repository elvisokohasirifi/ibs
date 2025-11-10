<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class SuperAdminSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(['email' => 'elvis@asaak.co'], [
            'name' => 'Super Admin',
            'password' => Hash::make('Abetee518!'),
            'role' => 'superadmin',
        ]);
        User::updateOrCreate(['email' => 'elvisokohasirifi@gmail.com'], [
            'name' => 'Elvis Okoh-Asirifi',
            'password' => Hash::make('Abetee518!'),
            'role' => 'student',
        ]);
    }
}
