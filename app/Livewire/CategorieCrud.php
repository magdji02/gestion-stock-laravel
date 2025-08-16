<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Categorie;
use App\Models\Produit;
use App\Models\Mouvement;
use Illuminate\Support\Facades\DB;

class CategorieCrud extends Component
{
    use WithPagination;

    // Propriétés pour le formulaire
    public $nom, $selected_id;
    
    // Propriétés pour la recherche et filtres
    public $search = '';
    public $sortBy = 'nom';
    public $sortDirection = 'asc';
    
    // Propriétés pour l'affichage
    public $viewMode = 'cards'; // 'cards', 'list', 'detail'
    public $selectedCategorie = null;
    public $showForm = false;
    
    // Propriétés pour l'exploration
    public $selectedProduit = null;
    public $showProducts = false;
    public $selectedProduitHistorique = null;
    public $showHistorique = false;

    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $this->resetInputFields();
    }

    public function render()
    {
        $query = Categorie::withCount('produits');
        
        // Recherche
        if ($this->search) {
            $query->where('nom', 'like', '%' . $this->search . '%');
        }
        
        // Tri
        $query->orderBy($this->sortBy, $this->sortDirection);
        
        $categories = $query->paginate(12);
        
        return view('livewire.categorie-crud', compact('categories'));
    }

    public function updatingSearch()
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
        $this->selectedCategorie = null;
        $this->showProducts = false;
    }

    public function viewCategorie($id)
    {
        $this->selectedCategorie = Categorie::with(['produits' => function($query) {
            $query->selectRaw('products.*, (quantite * prix_achat) as valeur_stock')
                  ->withCount(['mouvements as total_mouvements'])
                  ->orderBy('designation');
        }])->find($id);
        $this->viewMode = 'detail';
    }

    public function toggleForm()
    {
        $this->showForm = !$this->showForm;
        if (!$this->showForm) {
            $this->resetInputFields();
        }
    }

    public function toggleProducts($categorieId)
    {
        if ($this->selectedCategorie && $this->selectedCategorie->id == $categorieId) {
            $this->showProducts = !$this->showProducts;
        } else {
            $this->selectedCategorie = Categorie::with('produits')->find($categorieId);
            $this->showProducts = true;
        }
    }

    public function resetInputFields()
    {
        $this->nom = '';
        $this->selected_id = null;
        $this->selectedCategorie = null;
        $this->selectedProduit = null;
        $this->showForm = false;
        $this->showProducts = false;
    }

    public function store()
    {
        $this->validate([
            'nom' => 'required|string|unique:categories,nom',
        ]);
        Categorie::create([
            'nom' => $this->nom,
        ]);
        $this->resetInputFields();
        session()->flash('success', 'Catégorie créée avec succès !');
    }

    public function edit($id)
    {
        $cat = Categorie::findOrFail($id);
        $this->selected_id = $id;
        $this->nom = $cat->nom;
        $this->showForm = true;
    }

    public function update()
    {
        $this->validate([
            'nom' => 'required|string|unique:categories,nom,' . $this->selected_id,
        ]);
        if ($this->selected_id) {
            $cat = Categorie::find($this->selected_id);
            $cat->update(['nom' => $this->nom]);
            $this->resetInputFields();
            session()->flash('success', 'Catégorie modifiée avec succès !');
        }
    }

    public function delete($id)
    {
        $cat = Categorie::find($id);
        if ($cat && $cat->produits->count() == 0) {
            $cat->delete();
            session()->flash('success', 'Catégorie supprimée avec succès !');
        } else {
            session()->flash('error', 'Impossible de supprimer cette catégorie car elle contient des produits.');
        }
        $this->resetInputFields();
    }

    public function viewProduitHistorique($produitId)
    {
        $this->selectedProduitHistorique = Produit::with(['mouvements' => function($query) {
            $query->with('user')->orderBy('created_at', 'desc');
        }])->find($produitId);
        $this->showHistorique = true;
    }

    public function closeHistorique()
    {
        $this->selectedProduitHistorique = null;
        $this->showHistorique = false;
    }
}
