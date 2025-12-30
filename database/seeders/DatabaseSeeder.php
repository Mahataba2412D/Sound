<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UserSeeder::class,
            GeneralSeeder::class,
            // Add Music/Video seeders if you create them later
        ]);
    }
}
