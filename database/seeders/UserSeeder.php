<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
      
        User::updateOrCreate(
            ['email' => 'admin@sound.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 1
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@sound.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'role' => 0
            ]
        );
    }
}
