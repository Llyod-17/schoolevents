<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
   
public function run(): void
{
    $categories = ['Olahraga', 'Seni & Budaya', 'Akademik', 'Ekskul', 'Lomba'];
    foreach ($categories as $name) {
        \App\Models\Category::create(['name' => $name]);
    }
}
}
