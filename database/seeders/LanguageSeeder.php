<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
  
    public function run()
{
    $languages = ['English', 'Urdu', 'Hindi', 'Pashto', 'Saraiki', 'Balochi'];
    foreach ($languages as $lang) {
        \App\Models\Language::create(['name' => $lang]);
    }
}
}
