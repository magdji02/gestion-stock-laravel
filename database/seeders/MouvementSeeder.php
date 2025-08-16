<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MouvementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $prod1 = \App\Models\Produit::where('reference', '1.2')->first();
        $prod2 = \App\Models\Produit::where('reference', '2.1')->first();
        \App\Models\Mouvement::insert([
            [
                'produit_id' => $prod1 ? $prod1->id : 1,
                'type' => 'entree',
                'quantite' => 20,
                'date_mouvement' => now()->subDays(2),
                'user_id' => 1,
                'notes' => 'Réception fournisseur',
            ],
            [
                'produit_id' => $prod2 ? $prod2->id : 2,
                'type' => 'sortie',
                'quantite' => 5,
                'date_mouvement' => now()->subDay(),
                'user_id' => 1,
                'notes' => 'Vente client',
            ],
        ]);
    }
}
