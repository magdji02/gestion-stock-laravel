<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary"><i class="bi bi-arrow-left-right"></i> Gestion des Mouvements</h2>
        <span class="badge bg-info fs-6">Total : {{ $mouvements->total() }}</span>
    </div>

    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Formulaire d'ajout -->
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Enregistrer un mouvement</h5>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="store">
                        <div class="mb-3">
                            <label class="form-label">Produit *</label>
                            <select class="form-select @error('produit_id') is-invalid @enderror" wire:model="produit_id">
                                <option value="">Sélectionner un produit</option>
                                @foreach($produits as $produit)
                                    <option value="{{ $produit->id }}">
                                        {{ $produit->designation }} (Stock: {{ $produit->quantite }})
                                    </option>
                                @endforeach
                            </select>
                            @error('produit_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Type *</label>
                                    <select class="form-select @error('type') is-invalid @enderror" wire:model="type">
                                        <option value="">Type</option>
                                        <option value="entree">Entrée</option>
                                        <option value="sortie">Sortie</option>
                                    </select>
                                    @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Quantité *</label>
                                    <input type="number" class="form-control @error('quantite') is-invalid @enderror" 
                                           wire:model="quantite" min="1" placeholder="Quantité">
                                    @error('quantite') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      wire:model="notes" rows="3" placeholder="Notes (optionnel)"></textarea>
                            @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Enregistrer
                            </button>
                            <button type="button" class="btn btn-secondary" wire:click="resetForm">
                                <i class="bi bi-arrow-clockwise"></i> Réinitialiser
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Liste des mouvements -->
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="bi bi-list"></i> Historique des mouvements</h5>
                </div>
                <div class="card-body">
                    <!-- Filtres -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input type="text" class="form-control" placeholder="Rechercher un produit..." 
                                   wire:model.lazy="search">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" wire:model="filterType">
                                <option value="">Tous les types</option>
                                <option value="entree">Entrées</option>
                                <option value="sortie">Sorties</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" wire:model="filterProduit">
                                <option value="">Tous les produits</option>
                                @foreach($produits as $produit)
                                    <option value="{{ $produit->id }}">{{ $produit->designation }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-outline-secondary w-100" wire:click="resetFilters">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Table des mouvements -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Date</th>
                                    <th>Produit</th>
                                    <th>Type</th>
                                    <th>Quantité</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($mouvements as $mouvement)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($mouvement->date_mouvement)->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <strong>{{ $mouvement->produit->designation ?? 'Produit supprimé' }}</strong><br>
                                            <small class="text-muted">{{ $mouvement->produit->reference ?? '' }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $mouvement->type === 'entree' ? 'success' : 'danger' }}">
                                                <i class="bi {{ $mouvement->type === 'entree' ? 'bi-arrow-down-circle' : 'bi-arrow-up-circle' }}"></i>
                                                {{ ucfirst($mouvement->type) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="fw-bold fs-6">{{ $mouvement->quantite }}</span>
                                        </td>
                                        <td>
                                            @if($mouvement->notes)
                                                <small>{{ $mouvement->notes }}</small>
                                            @else
                                                <small class="text-muted">-</small>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                            Aucun mouvement trouvé
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    {{ $mouvements->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Custom CSS -->
    <style>
    .card {
        border-radius: 1rem;
        border: none;
    }
    .card-header {
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
    }
    .form-control, .form-select {
        border-radius: 0.5rem;
    }
    .btn {
        border-radius: 0.5rem;
    }
    .table th, .table td {
        vertical-align: middle;
    }
    .badge {
        font-size: 0.85rem;
        padding: 0.5em 0.8em;
    }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</div>
