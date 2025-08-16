<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use App\Models\Produit;
use App\Models\Categorie;
use App\Models\Mouvement;
use App\Models\Facture;

class Dashboard extends Component
{
    public $module = 'dashboard';

    // Statistiques principales
    public $stats = [];
    public $produitsEnAlerte = [];
    public $derniersVentes = [];
    public $meilleursClients = [];
    public $ventesParMois = [];
    public $produitsPlusVendus = [];

    protected $listeners = ['openModule' => 'setModule'];

    public function setModule($module)
    {
        $this->module = $module;
    }

    public function mount()
    {
        $this->calculerStatistiques();
    }

    public function calculerStatistiques()
    {
                // Statistiques générales
        $this->stats = [
            'total_produits' => Produit::count(),
            'total_categories' => Categorie::count(),
            'valeur_stock_total' => Produit::sum(DB::raw('quantite * prix_achat')),
            'valeur_stock_vente' => Produit::sum(DB::raw('quantite * prix_vente')),
            'produits_en_rupture' => Produit::where('quantite', '<=', 0)->count(),
            'produits_alerte' => Produit::where('alerte_active', true)->whereColumn('quantite', '<=', 'seuil_alerte')->count(),
            'total_factures' => Facture::count(),
            'chiffre_affaires' => Facture::sum('total'),
            'factures_mois' => Facture::whereMonth('date_facture', now()->month)->count(),
            'ca_mois' => Facture::whereMonth('date_facture', now()->month)->sum('total'),
        ];

        // Produits en alerte
        $this->produitsEnAlerte = Produit::where('alerte_active', true)
            ->whereColumn('quantite', '<=', 'seuil_alerte')
            ->with('categorie')
            ->orderBy('quantite', 'asc')
            ->take(5)
            ->get();

        // Dernières ventes (factures)
        $this->derniersVentes = Facture::with('items.produit')
            ->orderBy('date_facture', 'desc')
            ->take(5)
            ->get();

        // Produits les plus vendus
        $this->produitsPlusVendus = DB::table('facture_items')
            ->join('factures', 'facture_items.facture_id', '=', 'factures.id')
            ->join('products', 'facture_items.produit_id', '=', 'products.id')
            ->select('products.designation', 'products.id', DB::raw('SUM(facture_items.quantite) as total_vendu'), DB::raw('SUM(facture_items.total_ligne) as ca_produit'))
            ->groupBy('products.id', 'products.designation')
            ->orderByDesc('total_vendu')
            ->take(5)
            ->get();

        // Ventes par mois (6 derniers mois)
        $this->ventesParMois = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $this->ventesParMois[] = [
                'mois' => $date->format('M Y'),
                'ca' => Facture::whereYear('date_facture', $date->year)
                    ->whereMonth('date_facture', $date->month)
                    ->sum('total'),
                'factures' => Facture::whereYear('date_facture', $date->year)
                    ->whereMonth('date_facture', $date->month)
                    ->count()
            ];
        }
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
