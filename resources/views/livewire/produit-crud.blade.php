<div class="container-fluid">
    
    <!-- Messages de notification -->
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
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

    <!-- Formulaire d'ajout/modification (Modal ou Collapsible) -->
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
    @endif

    <!-- Affichage détaillé d'un produit -->
    @if($viewMode === 'detail' && $selectedProduct)
        <div class="card border-0 shadow-lg mb-4" style="background: rgba(255,255,255,0.98);">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-eye me-2"></i>Détails du produit
                </h5>
                <button wire:click="setViewMode('cards')" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-arrow-left me-2"></i>Retour
                </button>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Informations principales -->
                    <div class="col-lg-8">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Désignation</label>
                                <h4 class="fw-bold text-primary">{{ $selectedProduct->designation }}</h4>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Référence</label>
                                <h5 class="fw-bold">{{ $selectedProduct->reference }}</h5>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Catégorie</label>
                                <p class="mb-0">
                                    <span class="badge bg-secondary fs-6">
                                        {{ $selectedProduct->categorie->nom ?? 'Aucune' }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Statut stock</label>
                                <p class="mb-0">
                                    @if($selectedProduct->quantite <= 0)
                                        <span class="badge bg-danger fs-6">En rupture</span>
                                    @elseif($selectedProduct->alerte_active && $selectedProduct->quantite <= $selectedProduct->seuil_alerte)
                                        <span class="badge bg-warning fs-6">Alerte stock</span>
                                    @else
                                        <span class="badge bg-success fs-6">Disponible</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Informations financières -->
                    <div class="col-lg-4">
                        <div class="bg-light rounded p-3 mb-3">
                            <h6 class="text-muted mb-3">Informations financières</h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Prix d'achat:</span>
                                <strong>{{ number_format($selectedProduct->prix_achat, 0, ',', ' ') }} FCFA</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Prix de vente:</span>
                                <strong class="text-success">{{ number_format($selectedProduct->prix_vente, 0, ',', ' ') }} FCFA</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Marge unitaire:</span>
                                <strong class="text-info">{{ number_format($selectedProduct->prix_vente - $selectedProduct->prix_achat, 0, ',', ' ') }} FCFA</strong>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span>Valeur stock:</span>
                                <strong class="text-primary">{{ number_format($selectedProduct->quantite * $selectedProduct->prix_achat, 0, ',', ' ') }} FCFA</strong>
                            </div>
                        </div>
                        
                        <div class="bg-light rounded p-3">
                            <h6 class="text-muted mb-3">Stock</h6>
                            <div class="text-center">
                                <h2 class="fw-bold {{ $selectedProduct->quantite <= $selectedProduct->seuil_alerte ? 'text-danger' : 'text-success' }}">
                                    {{ $selectedProduct->quantite }}
                                </h2>
                                <p class="text-muted mb-1">unités en stock</p>
                                <small class="text-muted">Seuil d'alerte: {{ $selectedProduct->seuil_alerte }}</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Actions rapides -->
                <div class="mt-4 d-flex gap-2">
                    <button wire:click="edit({{ $selectedProduct->id }})" class="btn btn-warning">
                        <i class="bi bi-pencil me-2"></i>Modifier
                    </button>
                    <button wire:click="delete({{ $selectedProduct->id }})" 
                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')"
                            class="btn btn-danger">
                        <i class="bi bi-trash me-2"></i>Supprimer
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Vue en cartes -->
    @if($viewMode === 'cards' && $viewMode !== 'detail')
        <div class="row">
            @forelse($produits as $produit)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 product-card" 
                         style="background: rgba(255,255,255,0.95); cursor: pointer;"
                         wire:click="viewProduct({{ $produit->id }})">
                        <div class="card-body">
                            <!-- Header de la carte -->
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="flex-grow-1">
                                    <h5 class="card-title fw-bold text-truncate">{{ $produit->designation }}</h5>
                                    <p class="text-muted small mb-1">{{ $produit->reference }}</p>
                                    <span class="badge bg-secondary">{{ $produit->categorie->nom ?? 'Sans catégorie' }}</span>
                                </div>
                                
                                <!-- Statut stock -->
                                <div class="text-end">
                                    @if($produit->quantite <= 0)
                                        <span class="badge bg-danger">Rupture</span>
                                    @elseif($produit->alerte_active && $produit->quantite <= $produit->seuil_alerte)
                                        <span class="badge bg-warning">Alerte</span>
                                    @else
                                        <span class="badge bg-success">Disponible</span>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Informations principales -->
                            <div class="row text-center mb-3">
                                <div class="col-4">
                                    <div class="border-end">
                                        <h6 class="fw-bold text-primary mb-0">{{ $produit->quantite }}</h6>
                                        <small class="text-muted">Stock</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="border-end">
                                        <h6 class="fw-bold text-success mb-0">{{ number_format($produit->prix_vente, 0) }}</h6>
                                        <small class="text-muted">FCFA</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <h6 class="fw-bold text-info mb-0">{{ number_format($produit->prix_vente - $produit->prix_achat, 0) }}</h6>
                                    <small class="text-muted">Marge</small>
                                </div>
                            </div>
                            
                            <!-- Actions -->
                            <div class="d-flex gap-2">
                                <button wire:click.stop="edit({{ $produit->id }})" 
                                        class="btn btn-sm btn-outline-warning flex-fill">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button wire:click.stop="delete({{ $produit->id }})" 
                                        onclick="return confirm('Supprimer ?')"
                                        class="btn btn-sm btn-outline-danger flex-fill">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-box-seam fs-1 text-muted"></i>
                        <h4 class="text-muted mt-3">Aucun produit trouvé</h4>
                        <p class="text-muted">Essayez de modifier vos critères de recherche</p>
                    </div>
                </div>
            @endforelse
        </div>
    @endif

    <!-- Vue en liste -->
    @if($viewMode === 'list' && $viewMode !== 'detail')
        <div class="card border-0 shadow-sm" style="background: rgba(255,255,255,0.95);">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th wire:click="sortBy('designation')" style="cursor: pointer;">
                                Désignation
                                @if($sortBy === 'designation')
                                    <i class="bi bi-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th wire:click="sortBy('reference')" style="cursor: pointer;">
                                Référence
                                @if($sortBy === 'reference')
                                    <i class="bi bi-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th>Catégorie</th>
                            <th wire:click="sortBy('quantite')" style="cursor: pointer;" class="text-center">
                                Stock
                                @if($sortBy === 'quantite')
                                    <i class="bi bi-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th wire:click="sortBy('prix_vente')" style="cursor: pointer;" class="text-end">
                                Prix vente
                                @if($sortBy === 'prix_vente')
                                    <i class="bi bi-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th class="text-center">Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produits as $produit)
                            <tr class="product-row" style="cursor: pointer;" wire:click="viewProduct({{ $produit->id }})">
                                <td>
                                    <div class="fw-bold">{{ $produit->designation }}</div>
                                </td>
                                <td>
                                    <code class="bg-light px-2 py-1 rounded">{{ $produit->reference }}</code>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $produit->categorie->nom ?? 'Sans catégorie' }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="fw-bold {{ $produit->quantite <= $produit->seuil_alerte ? 'text-danger' : 'text-success' }}">
                                        {{ $produit->quantite }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <strong>{{ number_format($produit->prix_vente, 0, ',', ' ') }} FCFA</strong>
                                </td>
                                <td class="text-center">
                                    @if($produit->quantite <= 0)
                                        <span class="badge bg-danger">Rupture</span>
                                    @elseif($produit->alerte_active && $produit->quantite <= $produit->seuil_alerte)
                                        <span class="badge bg-warning">Alerte</span>
                                    @else
                                        <span class="badge bg-success">Disponible</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <button wire:click.stop="edit({{ $produit->id }})" 
                                                class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button wire:click.stop="delete({{ $produit->id }})" 
                                                onclick="return confirm('Supprimer ce produit ?')"
                                                class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-box-seam fs-1 text-muted"></i>
                                    <h4 class="text-muted mt-3">Aucun produit trouvé</h4>
                                    <p class="text-muted">Essayez de modifier vos critères de recherche</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Pagination -->
    @if($produits->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $produits->links() }}
        </div>
    @endif

    <!-- Styles personnalisés -->
    <style>
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
            transition: all 0.3s ease;
        }

        .product-row:hover {
            background-color: rgba(102, 126, 234, 0.1) !important;
            transition: all 0.3s ease;
        }

        .table th[wire\:click] {
            user-select: none;
        }

        .table th[wire\:click]:hover {
            background-color: rgba(255,255,255,0.1);
        }

        .btn-group .btn {
            transition: all 0.2s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
    </style>

</div>
