<div class="container-fluid">
    
    <!-- Messages de notification -->
    @if (session()->has('success'))    <!-- Formulaire d'ajout/modification (Modal ou Collapsible) -->
    @if($showForm)
        <div class="card border-0 shadow-lg mb-4" style="background: rgba(255,255,255,0.98);">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-{{ $selected_id ? 'pencil' : 'plus-lg' }} me-2"></i>
                    {{ $selected_id ? 'Modifier le produit' : 'Nouveau produit' }}
                </h5>
            </div>
            <div class="card-body">
                <form wire:submit.prevent="{{ $selected_id ? 'update' : 'store' }}">
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Désignation *</label>
                            <input type="text" class="form-control form-control-lg" 
                                   wire:model="designation" placeholder="Nom du produit">
                            @error('designation') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Référence *</label>
                            <input type="text" class="form-control form-control-lg" 
                                   wire:model="reference" placeholder="REF-001">
                            @error('reference') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        
                        <div class="col-lg-3 mb-3">
                            <label class="form-label">Quantité *</label>
                            <input type="number" class="form-control form-control-lg" 
                                   wire:model="quantite" min="0" placeholder="0">
                            @error('quantite') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        
                        <div class="col-lg-3 mb-3">
                            <label class="form-label">Prix d'achat *</label>
                            <div class="input-group">
                                <input type="number" class="form-control form-control-lg" 
                                       wire:model="prix_achat" min="0" step="0.01" placeholder="0.00">
                                <span class="input-group-text">FCFA</span>
                            </div>
                            @error('prix_achat') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        
                        <div class="col-lg-3 mb-3">
                            <label class="form-label">Prix de vente *</label>
                            <div class="input-group">
                                <input type="number" class="form-control form-control-lg" 
                                       wire:model="prix_vente" min="0" step="0.01" placeholder="0.00">
                                <span class="input-group-text">FCFA</span>
                            </div>
                            @error('prix_vente') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        
                        <div class="col-lg-3 mb-3">
                            <label class="form-label">Seuil d'alerte *</label>
                            <input type="number" class="form-control form-control-lg" 
                                   wire:model="seuil_alerte" min="0" placeholder="5">
                            @error('seuil_alerte') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Catégorie *</label>
                            <select class="form-select form-select-lg" wire:model="categorie_id">
                                <option value="">Choisir une catégorie</option>
                                @foreach($categories as $categorie)
                                    <option value="{{ $categorie->id }}">{{ $categorie->nom }}</option>
                                @endforeach
                            </select>
                            @error('categorie_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Alerte de stock</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" 
                                       wire:model="alerte_active" id="alerte_active">
                                <label class="form-check-label" for="alerte_active">
                                    Activer les alertes de stock
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" wire:click="toggleForm" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-x me-2"></i>Annuler
                        </button>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-{{ $selected_id ? 'check-lg' : 'plus-lg' }} me-2"></i>
                            {{ $selected_id ? 'Modifier' : 'Créer' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endifclass="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Barre d'outils principale -->
    <div class="card border-0 shadow-sm mb-4" style="background: rgba(255,255,255,0.95);">
        <div class="card-body">
            <div class="row align-items-center">
                <!-- Titre et statistiques -->
                <div class="col-lg-4">
                    <h4 class="mb-1 fw-bold text-primary">
                        <i class="bi bi-box-seam me-2"></i>Gestion des Produits
                    </h4>
                    <small class="text-muted">{{ $produits->total() }} produit(s) au total</small>
                </div>
                
                <!-- Barre de recherche -->
                <div class="col-lg-4">
                    <div class="position-relative">
                        <input type="text" 
                               class="form-control form-control-lg rounded-pill ps-5" 
                               placeholder="Rechercher un produit..." 
                               wire:model.live.debounce.300ms="search">
                        <i class="bi bi-search position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                    </div>
                </div>
                
                <!-- Boutons d'action -->
                <div class="col-lg-4 text-end">
                    <button wire:click="toggleForm" 
                            class="btn btn-primary btn-lg rounded-pill me-2">
                        <i class="bi bi-plus-lg me-2"></i>Nouveau Produit
                    </button>
                    
                    <!-- Boutons de vue -->
                    <div class="btn-group" role="group">
                        <button wire:click="setViewMode('cards')" 
                                class="btn btn-outline-secondary {{ $viewMode === 'cards' ? 'active' : '' }}">
                            <i class="bi bi-grid-3x3-gap"></i>
                        </button>
                        <button wire:click="setViewMode('list')" 
                                class="btn btn-outline-secondary {{ $viewMode === 'list' ? 'active' : '' }}">
                            <i class="bi bi-list-ul"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card border-0 shadow-sm mb-4" style="background: rgba(255,255,255,0.95);">
        <div class="card-body py-3">
            <div class="row align-items-center">
                <div class="col-lg-3">
                    <label class="form-label text-muted mb-1">Catégorie</label>
                    <select class="form-select" wire:model.live="filterCategorie">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $categorie)
                            <option value="{{ $categorie->id }}">{{ $categorie->nom }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-lg-3">
                    <label class="form-label text-muted mb-1">Stock</label>
                    <select class="form-select" wire:model.live="filterStock">
                        <option value="">Tous les stocks</option>
                        <option value="disponible">En stock</option>
                        <option value="alerte">En alerte</option>
                        <option value="rupture">En rupture</option>
                    </select>
                </div>
                
                <div class="col-lg-3">
                    <label class="form-label text-muted mb-1">Trier par</label>
                    <select class="form-select" wire:model.live="sortBy">
                        <option value="designation">Désignation</option>
                        <option value="reference">Référence</option>
                        <option value="quantite">Quantité</option>
                        <option value="prix_vente">Prix de vente</option>
                        <option value="created_at">Date de création</option>
                    </select>
                </div>
                
                <div class="col-lg-3">
                    <label class="form-label text-muted mb-1">Ordre</label>
                    <select class="form-select" wire:model.live="sortDirection">
                        <option value="asc">Croissant</option>
                        <option value="desc">Décroissant</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
            <div class="col-md-3">
                <select class="form-control" wire:model="categorie_id">
                    <option value="">Catégorie</option>
                    @foreach(App\Models\Categorie::all() as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">
                    {{ $selected_id ? 'Modifier' : 'Ajouter' }}
                </button>
                <button type="button" class="btn btn-secondary" wire:click="resetInputFields">Annuler</button>
            </div>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Catégorie</th>
                <th>Désignation</th>
                <th>Référence</th>
                <th>Quantité</th>
                <th>Prix Achat</th>
                <th>Prix Vente</th>
                <th>Seuil Alerte</th>
                <th>Alerte</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produits as $prod)
                <tr @if($prod->alerte_active && $prod->quantite <= $prod->seuil_alerte) style="background:#ffe5e5" @endif>
                    <td>{{ $prod->categorie->nom ?? '' }}</td>
                    <td>{{ $prod->designation }}</td>
                    <td>{{ $prod->reference }}</td>
                    <td>{{ $prod->quantite }}</td>
                    <td>{{ number_format($prod->prix_achat,2) }}</td>
                    <td>{{ number_format($prod->prix_vente,2) }}</td>
                    <td>{{ $prod->seuil_alerte }}</td>
                    <td>{{ $prod->alerte_active ? 'Oui' : 'Non' }}</td>
                    <td>
                        <button class="btn btn-sm btn-info" wire:click="edit({{ $prod->id }})">Modifier</button>
                        <button class="btn btn-sm btn-danger" wire:click="delete({{ $prod->id }})">Supprimer</button>
                    </td>
                </tr>
                <tr>
                    <td colspan="9">
                        @livewire('mouvement-produit', ['produit_id' => $prod->id], key('mvt-'.$prod->id))
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
