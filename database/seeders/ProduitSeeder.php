<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProduitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cat1 = \App\Models\Categorie::where('nom', 'Tube Carré')->first();
        $cat2 = \App\Models\Categorie::where('nom', 'Fer Plat')->first();
        \App\Models\Produit::insert([
            [
                'categorie_id' => $cat1 ? $cat1->id : 1,
                'designation' => 'Barre Tube carré 16',
                'reference' => '1.2',
                'quantite' => 50,
                'prix_achat' => 10.5,
                'prix_vente' => 15.0,
                'seuil_alerte' => 10,
                'alerte_active' => true,
            ],
            [
                'categorie_id' => $cat2 ? $cat2->id : 2,
                'designation' => 'Fer plat 20x4',
                'reference' => '2.1',
                'quantite' => 30,
                'prix_achat' => 8.0,
                'prix_vente' => 12.0,
                'seuil_alerte' => 5,
                'alerte_active' => true,
            ],
        ]);
    }
}
