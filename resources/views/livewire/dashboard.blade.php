<div class="min-vh-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    
    <!-- Header Moderne avec couleur dynamique -->
    @php
        $headerColors = [
            'dashboard' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
            'produit-crud' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
            'categorie-crud' => 'linear-gradient(135deg, #28a745 0%, #20c997 100%)',
            'mouvement-crud' => 'linear-gradient(135deg, #ffc107 0%, #fd7e14 100%)',
            'facture-crud' => 'linear-gradient(135deg, #17a2b8 0%, #007bff 100%)'
        ];
        $currentGradient = $headerColors[$module] ?? $headerColors['dashboard'];
        
        $moduleInfo = [
            'dashboard' => ['title' => 'TABLEAU DE BORD', 'subtitle' => 'Vue d\'ensemble complète', 'icon' => 'bi-grid-3x3-gap'],
            'produit-crud' => ['title' => 'GESTION PRODUITS', 'subtitle' => 'Stock et inventaire', 'icon' => 'bi-box-seam'],
            'categorie-crud' => ['title' => 'GESTION CATÉGORIES', 'subtitle' => 'Organisation des produits', 'icon' => 'bi-tags'],
            'mouvement-crud' => ['title' => 'GESTION MOUVEMENTS', 'subtitle' => 'Entrées et sorties', 'icon' => 'bi-arrow-left-right'],
            'facture-crud' => ['title' => 'GESTION FACTURES', 'subtitle' => 'Ventes et facturation', 'icon' => 'bi-receipt-cutoff']
        ];
        $currentModule = $moduleInfo[$module] ?? $moduleInfo['dashboard'];
    @endphp
    
    <nav class="navbar navbar-expand-lg navbar-dark shadow-lg" style="background: {{ $currentGradient }}; border-bottom: 3px solid rgba(255,255,255,0.2);">
        <div class="container-fluid">
            <div class="navbar-brand d-flex align-items-center">
                <div class="me-3" style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi {{ $currentModule['icon'] }} text-white fs-4"></i>
                </div>
                <div>
                    <h4 class="mb-0 text-white fw-bold">{{ $currentModule['title'] }}</h4>
                    <small class="text-white-75">{{ $currentModule['subtitle'] }}</small>
                </div>
            </div>
            
            <div class="d-flex align-items-center">
                @if($module !== 'dashboard')
                    <button wire:click="setModule('dashboard')" class="btn btn-outline-light me-3">
                        <i class="bi bi-arrow-left me-2"></i>Retour
                    </button>
                @endif
                <div class="me-4 text-white text-end">
                    <div class="fw-bold">{{ now()->format('l d F Y') }}</div>
                    <small class="text-white-75">{{ now()->format('H:i') }}</small>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-light rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-2"></i>Gérant
                        <i class="bi bi-chevron-down ms-2"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    @if($module === 'dashboard')
        <!-- Dashboard Principal -->
        <div class="container-fluid py-4">
            
            <!-- Bienvenue -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-lg" style="background: rgba(255,255,255,0.95); backdrop-filter: blur(10px);">
                        <div class="card-body text-center py-4">
                            <h2 class="text-dark mb-2">
                                <i class="bi bi-emoji-smile text-warning me-2"></i>
                                Bonjour ! Bienvenue sur votre tableau de bord
                            </h2>
                            <p class="text-muted">Voici un résumé de votre activité commerciale et de votre stock</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques Principales - 4 cartes -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-lg h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="card-body text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="mb-0 fw-bold">{{ number_format($stats['total_produits']) }}</h3>
                                    <small>Produits en stock</small>
                                </div>
                                <div class="fs-1 opacity-75">
                                    <i class="bi bi-box-seam"></i>
                                </div>
                            </div>
                            <div class="mt-3">
                                <small><i class="bi bi-arrow-up me-1"></i>{{ $stats['total_categories'] }} catégories</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-lg h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <div class="card-body text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="mb-0 fw-bold">{{ number_format($stats['valeur_stock_total'], 0, ',', ' ') }}</h3>
                                    <small>FCFA - Valeur stock</small>
                                </div>
                                <div class="fs-1 opacity-75">
                                    <i class="bi bi-currency-exchange"></i>
                                </div>
                            </div>
                            <div class="mt-3">
                                <small><i class="bi bi-arrow-up me-1"></i>{{ number_format($stats['valeur_stock_vente'], 0, ',', ' ') }} FCFA potentiel</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-lg h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <div class="card-body text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="mb-0 fw-bold">{{ number_format($stats['total_factures']) }}</h3>
                                    <small>Factures émises</small>
                                </div>
                                <div class="fs-1 opacity-75">
                                    <i class="bi bi-receipt"></i>
                                </div>
                            </div>
                            <div class="mt-3">
                                <small><i class="bi bi-calendar me-1"></i>{{ $stats['factures_mois'] }} ce mois</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-lg h-100" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                        <div class="card-body text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="mb-0 fw-bold">{{ number_format($stats['chiffre_affaires'], 0, ',', ' ') }}</h3>
                                    <small>FCFA - Chiffre d'affaires</small>
                                </div>
                                <div class="fs-1 opacity-75">
                                    <i class="bi bi-graph-up-arrow"></i>
                                </div>
                            </div>
                            <div class="mt-3">
                                <small><i class="bi bi-calendar me-1"></i>{{ number_format($stats['ca_mois'], 0, ',', ' ') }} FCFA ce mois</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Modules -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-lg" style="background: rgba(255,255,255,0.95);">
                        <div class="card-body">
                            <h5 class="card-title text-center mb-4">
                                <i class="bi bi-grid-3x3-gap me-2"></i>Accès Rapide aux Modules
                            </h5>
                            <div class="row text-center">
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <button wire:click="setModule('produit-crud')" class="btn btn-module-produit w-100 py-3 rounded-4 shadow-sm {{ $module === 'produit-crud' ? 'active' : '' }}">
                                        <i class="bi bi-box-seam fs-2 d-block mb-2"></i>
                                        <strong>Produits</strong><br>
                                        <small class="text-muted">Gérer le stock</small>
                                    </button>
                                </div>
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <button wire:click="setModule('categorie-crud')" class="btn btn-module-categorie w-100 py-3 rounded-4 shadow-sm {{ $module === 'categorie-crud' ? 'active' : '' }}">
                                        <i class="bi bi-tags fs-2 d-block mb-2"></i>
                                        <strong>Catégories</strong><br>
                                        <small class="text-muted">Organiser les produits</small>
                                    </button>
                                </div>
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <button wire:click="setModule('mouvement-crud')" class="btn btn-module-mouvement w-100 py-3 rounded-4 shadow-sm {{ $module === 'mouvement-crud' ? 'active' : '' }}">
                                        <i class="bi bi-arrow-left-right fs-2 d-block mb-2"></i>
                                        <strong>Mouvements</strong><br>
                                        <small class="text-muted">Entrées & Sorties</small>
                                    </button>
                                </div>
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <button wire:click="setModule('facture-crud')" class="btn btn-module-facture w-100 py-3 rounded-4 shadow-sm {{ $module === 'facture-crud' ? 'active' : '' }}">
                                        <i class="bi bi-receipt-cutoff fs-2 d-block mb-2"></i>
                                        <strong>Factures</strong><br>
                                        <small class="text-muted">Ventes & Facturation</small>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alertes et Informations Importantes -->
            <div class="row mb-4">
                <!-- Produits en Alerte -->
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-lg h-100" style="background: rgba(255,255,255,0.95);">
                        <div class="card-header bg-danger text-white">
                            <h6 class="mb-0">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                Produits en Alerte de Stock ({{ $stats['produits_alerte'] }})
                            </h6>
                        </div>
                        <div class="card-body">
                            @if($produitsEnAlerte->count() > 0)
                                @foreach($produitsEnAlerte as $produit)
                                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                        <div>
                                            <strong>{{ $produit->designation }}</strong><br>
                                            <small class="text-muted">{{ $produit->categorie->nom ?? 'Sans catégorie' }}</small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-danger">{{ $produit->quantite }} restant(s)</span><br>
                                            <small class="text-muted">Seuil: {{ $produit->seuil_alerte }}</small>
                                        </div>
                                    </div>
                                @endforeach
                                <div class="text-center mt-3">
                                    <button wire:click="setModule('produit-crud')" class="btn btn-sm btn-danger">
                                        <i class="bi bi-arrow-right me-1"></i>Voir tous les produits
                                    </button>
                                </div>
                            @else
                                <div class="text-center text-muted py-4">
                                    <i class="bi bi-check-circle fs-1 text-success"></i>
                                    <p class="mt-2">Aucun produit en alerte !</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Dernières Ventes -->
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-lg h-100" style="background: rgba(255,255,255,0.95);">
                        <div class="card-header bg-success text-white">
                            <h6 class="mb-0">
                                <i class="bi bi-graph-up me-2"></i>
                                Dernières Ventes
                            </h6>
                        </div>
                        <div class="card-body">
                            @if($derniersVentes->count() > 0)
                                @foreach($derniersVentes as $vente)
                                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                        <div>
                                            <strong>{{ $vente->numero_facture }}</strong><br>
                                            <small class="text-muted">{{ $vente->client_nom }}</small>
                                        </div>
                                        <div class="text-end">
                                            <span class="fw-bold text-success">{{ number_format($vente->total, 0, ',', ' ') }} FCFA</span><br>
                                            <small class="text-muted">{{ $vente->date_facture->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                @endforeach
                                <div class="text-center mt-3">
                                    <button wire:click="setModule('facture-crud')" class="btn btn-sm btn-success">
                                        <i class="bi bi-arrow-right me-1"></i>Voir toutes les factures
                                    </button>
                                </div>
                            @else
                                <div class="text-center text-muted py-4">
                                    <i class="bi bi-receipt fs-1"></i>
                                    <p class="mt-2">Aucune vente enregistrée</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Produits les Plus Vendus -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-lg" style="background: rgba(255,255,255,0.95);">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0">
                                <i class="bi bi-star me-2"></i>
                                Produits les Plus Vendus
                            </h6>
                        </div>
                        <div class="card-body">
                            @if($produitsPlusVendus->count() > 0)
                                <div class="row">
                                    @foreach($produitsPlusVendus as $index => $produit)
                                        <div class="col-lg-4 col-md-6 mb-3">
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-body text-center">
                                                    <div class="mb-2">
                                                        @if($index === 0)
                                                            <i class="bi bi-trophy-fill text-warning fs-2"></i>
                                                        @elseif($index === 1)
                                                            <i class="bi bi-award-fill text-secondary fs-2"></i>
                                                        @elseif($index === 2)
                                                            <i class="bi bi-award text-warning fs-2"></i>
                                                        @else
                                                            <i class="bi bi-star text-info fs-2"></i>
                                                        @endif
                                                    </div>
                                                    <h6 class="fw-bold">{{ $produit->designation }}</h6>
                                                    <p class="text-muted mb-1">{{ $produit->total_vendu }} unités vendues</p>
                                                    <span class="badge bg-success">{{ number_format($produit->ca_produit, 0, ',', ' ') }} FCFA</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center text-muted py-4">
                                    <i class="bi bi-graph-up fs-1"></i>
                                    <p class="mt-2">Aucune donnée de vente disponible</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    @endif
    <!-- Modules spécialisés -->
    @if($module === 'produit-crud')
        <div class="container-fluid py-4" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);">
            @livewire('produit-crud')
        </div>
    @endif

    @if($module === 'categorie-crud')
        <div class="container-fluid py-4" style="background: linear-gradient(135deg, rgba(40, 167, 69, 0.1) 0%, rgba(32, 201, 151, 0.1) 100%);">
            @livewire('categorie-crud')
        </div>
    @endif

    @if($module === 'mouvement-crud')
        <div class="container-fluid py-4" style="background: linear-gradient(135deg, rgba(255, 193, 7, 0.1) 0%, rgba(253, 126, 20, 0.1) 100%);">
            @livewire('mouvement-crud')
        </div>
    @endif

    @if($module === 'facture-crud')
        <div class="container-fluid py-4" style="background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(0, 123, 255, 0.1) 100%);">
            @livewire('facture-crud')
        </div>
    @endif

    <!-- Styles personnalisés -->
    <style>
        .card {
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
        }
        .btn {
            transition: all 0.3s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .navbar {
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        /* Styles des boutons modules avec couleurs spécifiques */
        .btn-module-produit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
        }
        .btn-module-produit:hover, .btn-module-produit.active {
            background: linear-gradient(135deg, #5a67d8 0%, #6a3093 100%);
            color: white;
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        .btn-module-produit small {
            color: rgba(255,255,255,0.8) !important;
        }
        
        .btn-module-categorie {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border: none;
        }
        .btn-module-categorie:hover, .btn-module-categorie.active {
            background: linear-gradient(135deg, #218838 0%, #1ea485 100%);
            color: white;
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
        }
        .btn-module-categorie small {
            color: rgba(255,255,255,0.8) !important;
        }
        
        .btn-module-mouvement {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            color: white;
            border: none;
        }
        .btn-module-mouvement:hover, .btn-module-mouvement.active {
            background: linear-gradient(135deg, #e0a800 0%, #e8690b 100%);
            color: white;
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(255, 193, 7, 0.4);
        }
        .btn-module-mouvement small {
            color: rgba(255,255,255,0.8) !important;
        }
        
        .btn-module-facture {
            background: linear-gradient(135deg, #17a2b8 0%, #007bff 100%);
            color: white;
            border: none;
        }
        .btn-module-facture:hover, .btn-module-facture.active {
            background: linear-gradient(135deg, #138496 0%, #0056b3 100%);
            color: white;
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(23, 162, 184, 0.4);
        }
        .btn-module-facture small {
            color: rgba(255,255,255,0.8) !important;
        }
        
        /* Effet de brillance sur les boutons actifs */
        .btn-module-produit.active::before,
        .btn-module-categorie.active::before,
        .btn-module-mouvement.active::before,
        .btn-module-facture.active::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.2) 50%, transparent 70%);
            border-radius: inherit;
            pointer-events: none;
        }
        
        /* Animation des cartes du dashboard */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .dashboard-card {
            animation: fadeInUp 0.6s ease-out;
        }
        
        /* Transparence text-white-75 pour header */
        .text-white-75 {
            color: rgba(255, 255, 255, 0.75) !important;
        }
    </style>
</div>
