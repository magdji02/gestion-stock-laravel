<?php

namespace App\Livewire;

use App\Models\Mouvement;
use App\Models\Produit;
use Livewire\Component;
use Livewire\WithPagination;

class MouvementCrud extends Component
{
    use WithPagination;

    public $produit_id, $type, $quantite, $notes;
    public $search = '';
    public $filterType = '';
    public $filterProduit = '';

    protected $rules = [
        'produit_id' => 'required|exists:products,id',
        'type' => 'required|in:entree,sortie',
        'quantite' => 'required|integer|min:1',
        'notes' => 'nullable|string|max:255',
    ];

    public function render()
    {
        $produits = Produit::all();
        
        $mouvements = Mouvement::with('produit')
            ->when($this->search, function($query) {
                $query->whereHas('produit', function($q) {
                    $q->where('designation', 'like', '%' . $this->search . '%')
                      ->orWhere('reference', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterType, function($query) {
                $query->where('type', $this->filterType);
            })
            ->when($this->filterProduit, function($query) {
                $query->where('produit_id', $this->filterProduit);
            })
            ->orderByDesc('date_mouvement')
            ->paginate(15);

        return view('livewire.mouvement-crud', compact('mouvements', 'produits'));
    }

    public function store()
    {
        $this->validate();

        $produit = Produit::findOrFail($this->produit_id);
        
        // Vérifier si on a assez de stock pour une sortie
        if ($this->type === 'sortie' && $this->quantite > $produit->quantite) {
            $this->addError('quantite', 'Stock insuffisant. Stock actuel: ' . $produit->quantite);
            return;
        }

        // Mettre à jour le stock
        if ($this->type === 'entree') {
            $produit->quantite += $this->quantite;
        } else {
            $produit->quantite -= $this->quantite;
        }
        $produit->save();

        // Créer le mouvement
        Mouvement::create([
            'produit_id' => $this->produit_id,
            'type' => $this->type,
            'quantite' => $this->quantite,
            'date_mouvement' => now(),
            'notes' => $this->notes,
        ]);

        $this->resetForm();
        session()->flash('message', 'Mouvement enregistré avec succès.');
    }

    public function resetForm()
    {
        $this->produit_id = '';
        $this->type = '';
        $this->quantite = '';
        $this->notes = '';
        $this->resetErrorBag();
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->filterType = '';
        $this->filterProduit = '';
    }
}
