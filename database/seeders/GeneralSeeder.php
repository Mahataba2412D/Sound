<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeneralSeeder extends Seeder
{
    public function run()
    {
     
        $languages = ['English', 'Urdu', 'Hindi', 'Punjabi', 'Spanish'];
        foreach ($languages as $lang) {
            DB::table('languages')->insertOrIgnore(['name' => $lang, 'created_at' => now(), 'updated_at' => now()]);
        }

        $genres = ['Pop', 'Rock', 'Hip Hop', 'Classical', 'Jazz', 'Electronic', 'Sufi'];
        foreach ($genres as $genre) {
            DB::table('genres')->insertOrIgnore(['name' => $genre, 'created_at' => now(), 'updated_at' => now()]);
        }

     
        $artists = [
            ['name' => 'Atif Aslam', 'bio' => 'Legendary Pakistani singer.'],
            ['name' => 'Arijit Singh', 'bio' => 'Soulful voice of India.'],
            ['name' => 'The Weeknd', 'bio' => 'Global pop superstar.'],
            ['name' => 'Nusrat Fateh Ali Khan', 'bio' => 'King of Qawwali.'],
            ['name' => 'Talha Anjum', 'bio' => 'Urdu Rap Pioneer.']
        ];

        foreach ($artists as $artist) {
            DB::table('artists')->insertOrIgnore([
                'name' => $artist['name'],
                'bio' => $artist['bio'],
                'image' => 'default_artist.jpg',
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
