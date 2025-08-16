<?php

namespace App\Livewire;

use Livewire\Component;

class MouvementProduit extends Component
{
    public $produit_id;
    public $type, $quantite, $notes;
    public $mouvements = [];

    public function mount($produit_id)
    {
        $this->produit_id = $produit_id;
        $this->resetInputFields();
    }

    public function render()
    {
    $this->mouvements = \App\Models\Mouvement::where('produit_id', $this->produit_id)->orderByDesc('date_mouvement')->get();
        return view('livewire.mouvement-produit');
    }

    public function resetInputFields()
    {
        $this->type = '';
        $this->quantite = '';
        $this->notes = '';
    }

    public function store()
    {
        $this->validate([
            'type' => 'required|in:entree,sortie',
            'quantite' => 'required|integer|min:1',
        ]);
        $produit = \App\Models\Produit::findOrFail($this->produit_id);
        if ($this->type === 'sortie' && $this->quantite > $produit->quantite) {
            $this->addError('quantite', 'La quantité en stock est insuffisante.');
            return;
        }
        // Mise à jour du stock
        if ($this->type === 'entree') {
            $produit->quantite += $this->quantite;
        } else {
            $produit->quantite -= $this->quantite;
        }
        $produit->save();
        // Création du mouvement
        \App\Models\Mouvement::create([
            'produit_id' => $this->produit_id,
            'type' => $this->type,
            'quantite' => $this->quantite,
            'date_mouvement' => now(),
            'notes' => $this->notes,
        ]);
        $this->resetInputFields();
    }
}
