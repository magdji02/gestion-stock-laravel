<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Categorie::insert([
            ['nom' => 'Tube Carré'],
            ['nom' => 'Fer Plat'],
            ['nom' => 'Tôle'],
        ]);
    }
}
