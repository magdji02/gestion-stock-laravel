<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Produit;
use App\Models\Categorie;

class ProduitCrud extends Component
{
    use WithPagination;

    // Propriétés pour le formulaire
    public $designation, $reference, $quantite, $prix_achat, $prix_vente, $seuil_alerte, $alerte_active, $categorie_id, $selected_id;
    
    // Propriétés pour la recherche et filtres
    public $search = '';
    public $filterCategorie = '';
    public $filterStock = '';
    public $sortBy = 'designation';
    public $sortDirection = 'asc';
    
    // Propriétés pour l'affichage
    public $viewMode = 'list'; // 'list', 'cards', 'detail'
    public $selectedProduct = null;
    public $showForm = false;

    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $this->resetInputFields();
    }

    public function render()
    {
        $query = Produit::with('categorie');
        
        // Recherche
        if ($this->search) {
            $query->where(function($q) {
                $q->where('designation', 'like', '%' . $this->search . '%')
                  ->orWhere('reference', 'like', '%' . $this->search . '%');
            });
        }
        
        // Filtre par catégorie
        if ($this->filterCategorie) {
            $query->where('categorie_id', $this->filterCategorie);
        }
        
        // Filtre par stock
        if ($this->filterStock == 'alerte') {
            $query->where('alerte_active', true)->whereColumn('quantite', '<=', 'seuil_alerte');
        } elseif ($this->filterStock == 'rupture') {
            $query->where('quantite', '<=', 0);
        } elseif ($this->filterStock == 'disponible') {
            $query->where('quantite', '>', 0);
        }
        
        // Tri
        $query->orderBy($this->sortBy, $this->sortDirection);
        
        $produits = $query->paginate(12);
        $categories = Categorie::all();
        
        return view('livewire.produit-crud', compact('produits', 'categories'));
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterCategorie()
    {
        $this->resetPage();
    }

    public function updatingFilterStock()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function setViewMode($mode)
    {
        $this->viewMode = $mode;
    }

    public function viewProduct($id)
    {
        $this->selectedProduct = Produit::with('categorie', 'mouvements')->find($id);
        $this->viewMode = 'detail';
    }

    public function toggleForm()
    {
        $this->showForm = !$this->showForm;
        if (!$this->showForm) {
            $this->resetInputFields();
        }
    }

    public function resetInputFields()
    {
        $this->designation = '';
        $this->reference = '';
        $this->quantite = '';
        $this->prix_achat = '';
        $this->prix_vente = '';
        $this->seuil_alerte = '';
        $this->alerte_active = true;
        $this->categorie_id = '';
        $this->selected_id = null;
        $this->selectedProduct = null;
        $this->showForm = false;
    }

    public function store()
    {
        $this->validate([
            'designation' => 'required|string',
            'reference' => 'required|string',
            'quantite' => 'required|integer|min:0',
            'prix_achat' => 'required|numeric|min:0',
            'prix_vente' => 'required|numeric|min:0',
            'seuil_alerte' => 'required|integer|min:0',
            'alerte_active' => 'boolean',
            'categorie_id' => 'required|exists:categories,id',
        ]);
        \App\Models\Produit::create([
            'designation' => $this->designation,
            'reference' => $this->reference,
            'quantite' => $this->quantite,
            'prix_achat' => $this->prix_achat,
            'prix_vente' => $this->prix_vente,
            'seuil_alerte' => $this->seuil_alerte,
            'alerte_active' => $this->alerte_active,
            'categorie_id' => $this->categorie_id,
        ]);
        $this->resetInputFields();
        session()->flash('success', 'Produit créé avec succès !');
    }

    public function edit($id)
    {
        $produit = \App\Models\Produit::findOrFail($id);
        $this->selected_id = $id;
        $this->designation = $produit->designation;
        $this->reference = $produit->reference;
        $this->quantite = $produit->quantite;
        $this->prix_achat = $produit->prix_achat;
        $this->prix_vente = $produit->prix_vente;
        $this->seuil_alerte = $produit->seuil_alerte;
        $this->alerte_active = $produit->alerte_active;
        $this->categorie_id = $produit->categorie_id;
    }

    public function update()
    {
        $this->validate([
            'designation' => 'required|string',
            'reference' => 'required|string',
            'quantite' => 'required|integer|min:0',
            'prix_achat' => 'required|numeric|min:0',
            'prix_vente' => 'required|numeric|min:0',
            'seuil_alerte' => 'required|integer|min:0',
            'alerte_active' => 'boolean',
            'categorie_id' => 'required|exists:categories,id',
        ]);
        if ($this->selected_id) {
            $produit = \App\Models\Produit::find($this->selected_id);
            $produit->update([
                'designation' => $this->designation,
                'reference' => $this->reference,
                'quantite' => $this->quantite,
                'prix_achat' => $this->prix_achat,
                'prix_vente' => $this->prix_vente,
                'seuil_alerte' => $this->seuil_alerte,
                'alerte_active' => $this->alerte_active,
                'categorie_id' => $this->categorie_id,
            ]);
            $this->resetInputFields();
            session()->flash('success', 'Produit modifié avec succès !');
        }
    }

    public function delete($id)
    {
        $produit = \App\Models\Produit::find($id);
        if ($produit && $produit->mouvements->count() == 0) {
            $produit->delete();
            session()->flash('success', 'Produit supprimé avec succès !');
        } else {
            session()->flash('error', 'Impossible de supprimer ce produit car il a des mouvements associés.');
        }
        $this->resetInputFields();
    }
}
