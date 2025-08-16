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
                    <h4 class="mb-1 fw-bold text-success">
                        <i class="bi bi-tags me-2"></i>Gestion des Catégories
                    </h4>
                    <small class="text-muted">{{ $categories->total() }} catégorie(s) au total</small>
                </div>
                
                <!-- Barre de recherche -->
                <div class="col-lg-4">
                    <div class="position-relative">
                        <input type="text" 
                               class="form-control form-control-lg rounded-pill ps-5" 
                               placeholder="Rechercher une catégorie..." 
                               wire:model.live.debounce.300ms="search">
                        <i class="bi bi-search position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                    </div>
                </div>
                
                <!-- Boutons d'action -->
                <div class="col-lg-4 text-end">
                    <button wire:click="toggleForm" 
                            class="btn btn-success btn-lg rounded-pill me-2">
                        <i class="bi bi-plus-lg me-2"></i>Nouvelle Catégorie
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

    <!-- Filtres et tri -->
    <div class="card border-0 shadow-sm mb-4" style="background: rgba(255,255,255,0.95);">
        <div class="card-body py-3">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <label class="form-label text-muted mb-1">Trier par</label>
                    <select class="form-select" wire:model.live="sortBy">
                        <option value="nom">Nom de catégorie</option>
                        <option value="produits_count">Nombre de produits</option>
                        <option value="created_at">Date de création</option>
                    </select>
                </div>
                
                <div class="col-lg-6">
                    <label class="form-label text-muted mb-1">Ordre</label>
                    <select class="form-select" wire:model.live="sortDirection">
                        <option value="asc">Croissant</option>
                        <option value="desc">Décroissant</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulaire d'ajout/modification -->
    @if($showForm)
        <div class="card border-0 shadow-lg mb-4" style="background: rgba(255,255,255,0.98);">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="bi bi-{{ $selected_id ? 'pencil' : 'plus-lg' }} me-2"></i>
                    {{ $selected_id ? 'Modifier la catégorie' : 'Nouvelle catégorie' }}
                </h5>
            </div>
            <div class="card-body">
                <form wire:submit.prevent="{{ $selected_id ? 'update' : 'store' }}">
                    <div class="row">
                        <div class="col-lg-8 mb-3">
                            <label class="form-label">Nom de la catégorie *</label>
                            <input type="text" class="form-control form-control-lg" 
                                   wire:model="nom" placeholder="Ex: Électronique, Vêtements, etc.">
                            @error('nom') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        
                        <div class="col-lg-4 d-flex align-items-end">
                            <div class="d-flex gap-2 w-100">
                                <button type="button" wire:click="toggleForm" class="btn btn-outline-secondary btn-lg flex-fill">
                                    <i class="bi bi-x me-2"></i>Annuler
                                </button>
                                <button type="submit" class="btn btn-success btn-lg flex-fill">
                                    <i class="bi bi-{{ $selected_id ? 'check-lg' : 'plus-lg' }} me-2"></i>
                                    {{ $selected_id ? 'Modifier' : 'Créer' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Affichage détaillé d'une catégorie -->
    @if($viewMode === 'detail' && $selectedCategorie)
        <div class="card border-0 shadow-lg mb-4" style="background: rgba(255,255,255,0.98);">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-eye me-2"></i>Détails de la catégorie : {{ $selectedCategorie->nom }}
                </h5>
                <button wire:click="setViewMode('cards')" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-arrow-left me-2"></i>Retour
                </button>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Informations de la catégorie -->
                    <div class="col-lg-4 mb-4">
                        <div class="bg-light rounded p-4 text-center">
                            <i class="bi bi-tags fs-1 text-success mb-3"></i>
                            <h3 class="fw-bold text-success">{{ $selectedCategorie->nom }}</h3>
                            <p class="text-muted mb-3">{{ $selectedCategorie->produits->count() }} produit(s)</p>
                            
                            <!-- Statistiques -->
                            <div class="row text-center">
                                <div class="col-6">
                                    <h6 class="fw-bold text-primary">{{ number_format($selectedCategorie->produits->sum('quantite')) }}</h6>
                                    <small class="text-muted">Unités total</small>
                                </div>
                                <div class="col-6">
                                    <h6 class="fw-bold text-info">{{ number_format($selectedCategorie->produits->sum(function($p) { return $p->quantite * $p->prix_achat; }), 0, ',', ' ') }}</h6>
                                    <small class="text-muted">FCFA valeur</small>
                                </div>
                            </div>
                            
                            <!-- Actions -->
                            <div class="mt-3 d-flex gap-2">
                                <button wire:click="edit({{ $selectedCategorie->id }})" class="btn btn-warning btn-sm flex-fill">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button wire:click="delete({{ $selectedCategorie->id }})" 
                                        onclick="return confirm('Supprimer cette catégorie ?')"
                                        class="btn btn-danger btn-sm flex-fill">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Liste des produits de cette catégorie -->
                    <div class="col-lg-8">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-box-seam me-2"></i>Produits de cette catégorie
                        </h6>
                        
                        @if($selectedCategorie->produits->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-success">
                                        <tr>
                                            <th>Produit</th>
                                            <th class="text-center">Stock</th>
                                            <th class="text-end">Prix vente</th>
                                            <th class="text-center">Statut</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($selectedCategorie->produits as $produit)
                                            <tr>
                                                <td>
                                                    <div>
                                                        <strong>{{ $produit->designation }}</strong><br>
                                                        <small class="text-muted">{{ $produit->reference }}</small>
                                                    </div>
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
                                                    <button wire:click="viewProduitHistorique({{ $produit->id }})" 
                                                            class="btn btn-sm btn-outline-info"
                                                            title="Voir l'historique des mouvements">
                                                        <i class="bi bi-clock-history"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-box fs-1 text-muted"></i>
                                <h5 class="text-muted mt-3">Aucun produit dans cette catégorie</h5>
                                <p class="text-muted">Ajoutez des produits à cette catégorie depuis la section Produits</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Vue en cartes -->
    @if($viewMode === 'cards' && $viewMode !== 'detail')
        <div class="row">
            @forelse($categories as $categorie)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 category-card" 
                         style="background: rgba(255,255,255,0.95); cursor: pointer;"
                         wire:click="viewCategorie({{ $categorie->id }})">
                        <div class="card-body">
                            <!-- Header de la carte -->
                            <div class="text-center mb-3">
                                <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                     style="width: 60px; height: 60px;">
                                    <i class="bi bi-tags text-white fs-3"></i>
                                </div>
                                <h5 class="card-title fw-bold">{{ $categorie->nom }}</h5>
                            </div>
                            
                            <!-- Statistiques -->
                            <div class="row text-center mb-3">
                                <div class="col-6">
                                    <div class="border-end">
                                        <h6 class="fw-bold text-primary mb-0">{{ $categorie->produits_count }}</h6>
                                        <small class="text-muted">Produits</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <h6 class="fw-bold text-success mb-0">
                                        {{ $categorie->created_at ? $categorie->created_at->format('d/m/Y') : 'N/A' }}
                                    </h6>
                                    <small class="text-muted">Créée le</small>
                                </div>
                            </div>
                            
                            <!-- Actions -->
                            <div class="d-flex gap-2">
                                <button wire:click.stop="edit({{ $categorie->id }})" 
                                        class="btn btn-sm btn-outline-warning flex-fill">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button wire:click.stop="delete({{ $categorie->id }})" 
                                        onclick="return confirm('Supprimer cette catégorie ?')"
                                        class="btn btn-sm btn-outline-danger flex-fill">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <button wire:click.stop="viewCategorie({{ $categorie->id }})" 
                                        class="btn btn-sm btn-outline-info flex-fill">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-tags fs-1 text-muted"></i>
                        <h4 class="text-muted mt-3">Aucune catégorie trouvée</h4>
                        <p class="text-muted">Créez votre première catégorie pour organiser vos produits</p>
                        <button wire:click="toggleForm" class="btn btn-success btn-lg">
                            <i class="bi bi-plus-lg me-2"></i>Créer une catégorie
                        </button>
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
                    <thead class="table-success">
                        <tr>
                            <th wire:click="sortBy('nom')" style="cursor: pointer;">
                                Nom de la catégorie
                                @if($sortBy === 'nom')
                                    <i class="bi bi-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th wire:click="sortBy('produits_count')" style="cursor: pointer;" class="text-center">
                                Nb. Produits
                                @if($sortBy === 'produits_count')
                                    <i class="bi bi-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th wire:click="sortBy('created_at')" style="cursor: pointer;" class="text-center">
                                Date création
                                @if($sortBy === 'created_at')
                                    <i class="bi bi-arrow-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $categorie)
                            <tr class="category-row" style="cursor: pointer;" wire:click="viewCategorie({{ $categorie->id }})">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success rounded-circle d-flex align-items-center justify-content-center me-3" 
                                             style="width: 40px; height: 40px;">
                                            <i class="bi bi-tags text-white"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $categorie->nom }}</div>
                                            <small class="text-muted">Catégorie #{{ $categorie->id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary fs-6">{{ $categorie->produits_count }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="fw-bold">{{ $categorie->created_at ? $categorie->created_at->format('d/m/Y') : 'N/A' }}</span><br>
                                    <small class="text-muted">{{ $categorie->created_at ? $categorie->created_at->diffForHumans() : 'N/A' }}</small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <button wire:click.stop="edit({{ $categorie->id }})" 
                                                class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button wire:click.stop="delete({{ $categorie->id }})" 
                                                onclick="return confirm('Supprimer cette catégorie ?')"
                                                class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                        <button wire:click.stop="viewCategorie({{ $categorie->id }})" 
                                                class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <i class="bi bi-tags fs-1 text-muted"></i>
                                    <h4 class="text-muted mt-3">Aucune catégorie trouvée</h4>
                                    <p class="text-muted">Créez votre première catégorie pour organiser vos produits</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Pagination -->
    @if($categories->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $categories->links() }}
        </div>
    @endif

    <!-- Styles personnalisés -->
    <style>
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
            transition: all 0.3s ease;
        }

        .category-row:hover {
            background-color: rgba(40, 167, 69, 0.1) !important;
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
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }

        .bg-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
        }
    </style>

    <!-- Modal Historique des Mouvements -->
    @if($showHistorique && $selectedProduitHistorique)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-xl">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-gradient" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);">
                        <h5 class="modal-title text-white">
                            <i class="bi bi-clock-history me-2"></i>
                            Historique des mouvements - {{ $selectedProduitHistorique->designation }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeHistorique"></button>
                    </div>
                    <div class="modal-body p-0">
                        <!-- En-tête avec informations du produit -->
                        <div class="bg-light p-4 border-bottom">
                            <div class="row">
                                <div class="col-md-3">
                                    <h6 class="text-muted mb-1">Référence</h6>
                                    <p class="fw-bold">{{ $selectedProduitHistorique->reference }}</p>
                                </div>
                                <div class="col-md-3">
                                    <h6 class="text-muted mb-1">Stock actuel</h6>
                                    <p class="fw-bold {{ $selectedProduitHistorique->quantite <= $selectedProduitHistorique->seuil_alerte ? 'text-danger' : 'text-success' }}">
                                        {{ $selectedProduitHistorique->quantite }} unités
                                    </p>
                                </div>
                                <div class="col-md-3">
                                    <h6 class="text-muted mb-1">Prix de vente</h6>
                                    <p class="fw-bold">{{ number_format($selectedProduitHistorique->prix_vente, 0, ',', ' ') }} FCFA</p>
                                </div>
                                <div class="col-md-3">
                                    <h6 class="text-muted mb-1">Total mouvements</h6>
                                    <p class="fw-bold text-info">{{ $selectedProduitHistorique->mouvements->count() }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Tableau des mouvements -->
                        <div class="p-4">
                            @if($selectedProduitHistorique->mouvements->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-info">
                                            <tr>
                                                <th>Date</th>
                                                <th>Type</th>
                                                <th class="text-center">Quantité</th>
                                                <th class="text-end">Prix unitaire</th>
                                                <th class="text-end">Valeur</th>
                                                <th>Utilisateur</th>
                                                <th>Motif</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($selectedProduitHistorique->mouvements as $mouvement)
                                                <tr>
                                                    <td>
                                                        <div>
                                                            <strong>{{ $mouvement->created_at ? $mouvement->created_at->format('d/m/Y') : 'N/A' }}</strong><br>
                                                            <small class="text-muted">{{ $mouvement->created_at ? $mouvement->created_at->format('H:i') : '' }}</small>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if($mouvement->type == 'entree')
                                                            <span class="badge bg-success">
                                                                <i class="bi bi-arrow-down-circle me-1"></i>Entrée
                                                            </span>
                                                        @elseif($mouvement->type == 'sortie')
                                                            <span class="badge bg-danger">
                                                                <i class="bi bi-arrow-up-circle me-1"></i>Sortie
                                                            </span>
                                                        @else
                                                            <span class="badge bg-warning">
                                                                <i class="bi bi-arrow-left-right me-1"></i>Ajustement
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="fw-bold {{ $mouvement->type == 'entree' ? 'text-success' : 'text-danger' }}">
                                                            {{ $mouvement->type == 'entree' ? '+' : '-' }}{{ $mouvement->quantite }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end">
                                                        {{ number_format($mouvement->prix_unitaire, 0, ',', ' ') }} FCFA
                                                    </td>
                                                    <td class="text-end">
                                                        <strong>{{ number_format($mouvement->quantite * $mouvement->prix_unitaire, 0, ',', ' ') }} FCFA</strong>
                                                    </td>
                                                    <td>
                                                        {{ $mouvement->user && $mouvement->user->name ? $mouvement->user->name : 'Système' }}
                                                    </td>
                                                    <td>
                                                        <small>{{ $mouvement->motif ?: 'Aucun motif' }}</small>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="bi bi-clock-history fs-1 text-muted"></i>
                                    <h5 class="text-muted mt-3">Aucun mouvement</h5>
                                    <p class="text-muted">Ce produit n'a encore aucun mouvement enregistré.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeHistorique">
                            <i class="bi bi-x-circle me-2"></i>Fermer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>
