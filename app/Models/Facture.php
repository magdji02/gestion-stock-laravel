<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_facture',
        'client_nom',
        'client_adresse',
        'taux_tva',
        'sous_total',
        'montant_tva',
        'total',
        'statut',
        'date_facture',
    ];

    protected $casts = [
        'date_facture' => 'datetime',
        'taux_tva' => 'decimal:2',
        'sous_total' => 'decimal:2',
        'montant_tva' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(FactureItem::class);
    }

    public function calculerTotaux()
    {
        $this->sous_total = $this->items->sum('total_ligne');
        $this->montant_tva = 0; // Pas de TVA au Sénégal
        $this->total = $this->sous_total; // Total = Sous-total (sans TVA)
        $this->save();
    }

    public static function genererNumeroFacture()
    {
        $annee = date('Y');
        
        // Trouver le dernier numéro utilisé pour cette année
        $derniereFacture = self::whereYear('created_at', $annee)
            ->orderBy('numero_facture', 'desc')
            ->first();
            
        if ($derniereFacture) {
            // Extraire le numéro de la dernière facture (ex: FAC-2025-0003 -> 3)
            $parts = explode('-', $derniereFacture->numero_facture);
            $dernierNumero = intval(end($parts));
        } else {
            $dernierNumero = 0;
        }
        
        // Générer le nouveau numéro en incrémentant
        do {
            $dernierNumero++;
            $nouveauNumero = 'FAC-' . $annee . '-' . str_pad($dernierNumero, 4, '0', STR_PAD_LEFT);
        } while (self::where('numero_facture', $nouveauNumero)->exists());
        
        return $nouveauNumero;
    }

    // Accesseur pour la compatibilité avec l'ancienne propriété montant_total
    public function getMontantTotalAttribute()
    {
        return $this->total;
    }
}
