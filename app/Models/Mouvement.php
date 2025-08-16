<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Mouvement extends Model
{
    use HasFactory;
    protected $table = 'movements';
    protected $fillable = [
        'produit_id',
        'quantite',
        'user_id',
        'type',
        'date_mouvement',
        // Ajoutez ici les autres champs à autoriser en assignation de masse
    ];

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'produit_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
