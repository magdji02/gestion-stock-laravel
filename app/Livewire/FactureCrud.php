<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Facture;
use App\Models\FactureItem;
use App\Models\Produit;

class FactureCrud extends Component
{
    use WithPagination;

    public $factures;
    public $factureActive = null;
    public $showForm = false;
    
    // Champs de la facture
    public $client_nom = '';
    public $client_adresse = '';
    
    // Ligne en cours d'ajout
    public $produit_id = '';
    public $quantite = 1;
    public $prix_unitaire = 0;
    
    public $produits = [];

    public function mount()
    {
        $this->loadProduits();
    }

    private function loadProduits()
    {
        $this->produits = Produit::all();
    }

    public function nouvelleFacture()
    {
        $this->resetForm();
        $this->factureActive = new Facture();
        $this->factureActive->numero_facture = 'FAC-' . date('Y') . '-' . str_pad((Facture::count() + 1), 4, '0', STR_PAD_LEFT);
        $this->factureActive->date_facture = now();
        $this->showForm = true;
    }

    public function modifierFacture($id)
    {
        $this->factureActive = Facture::with('items')->findOrFail($id);
        $this->client_nom = $this->factureActive->client_nom;
        $this->client_adresse = $this->factureActive->client_adresse;
        $this->showForm = true;
    }

    public function ajouterLigne()
    {
        $this->validate([
            'produit_id' => 'required',
            'quantite' => 'required|numeric|min:1',
            'prix_unitaire' => 'required|numeric|min:0',
        ]);

        // Vérifier si le produit existe déjà dans la facture
        $existingItem = $this->factureActive->items()
            ->where('produit_id', $this->produit_id)
            ->first();

        if ($existingItem) {
            $existingItem->quantite += $this->quantite;
            $existingItem->save();
        } else {
            $this->factureActive->items()->create([
                'produit_id' => $this->produit_id,
                'quantite' => $this->quantite,
                'prix_unitaire' => $this->prix_unitaire,
                'total' => $this->quantite * $this->prix_unitaire,
            ]);
        }

        // Reset des champs
        $this->reset(['produit_id', 'quantite', 'prix_unitaire']);
        $this->factureActive->refresh();
    }

    public function supprimerLigne($itemId)
    {
        FactureItem::find($itemId)->delete();
        $this->factureActive->refresh();
    }

    public function sauvegarderFacture()
    {
        $this->validate([
            'client_nom' => 'required',
            'client_adresse' => 'required',
        ]);

        if (!$this->factureActive->exists) {
            $this->factureActive->client_nom = $this->client_nom;
            $this->factureActive->client_adresse = $this->client_adresse;
            $this->factureActive->total = 0;
            $this->factureActive->save();
        } else {
            $this->factureActive->update([
                'client_nom' => $this->client_nom,
                'client_adresse' => $this->client_adresse,
            ]);
        }

        // Calculer le total
        $total = $this->factureActive->items()->sum('total');
        $this->factureActive->update(['total' => $total]);

        session()->flash('success', 'Facture sauvegardée avec succès!');
        $this->resetForm();
    }

    public function supprimerFacture($id)
    {
        $facture = Facture::findOrFail($id);
        $facture->items()->delete();
        $facture->delete();
        
        session()->flash('success', 'Facture supprimée avec succès!');
    }

    private function resetForm()
    {
        $this->reset(['client_nom', 'client_adresse', 'produit_id', 'quantite', 'prix_unitaire']);
        $this->factureActive = null;
        $this->showForm = false;
    }

    public function annuler()
    {
        $this->resetForm();
    }

    public function render()
    {
        $factures = Facture::with('items')->orderBy('created_at', 'desc')->paginate(10);
        
        return view('livewire.facture-crud', [
            'factures' => $factures
        ]);
    }
}
