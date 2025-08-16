<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;
    protected $table = 'products';
    protected $fillable = [
        'categorie_id',
        'designation',
        'reference',
        'quantite',
        'prix_achat',
        'prix_vente',
        'seuil_alerte',
        'alerte_active',
    ];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function mouvements()
    {
        return $this->hasMany(Mouvement::class, 'produit_id');
    }
}
