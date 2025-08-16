<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary"><i class="bi bi-receipt"></i> Gestion des Factures</h2>
        <button class="btn btn-primary" wire:click="nouvelleFacture">
            <i class="bi bi-plus-circle"></i> Nouvelle Facture
        </button>
    </div>

    @if(session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($showForm)
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-file-earmark-text"></i> 
                    {{ $factureActive && $factureActive->exists ? 'Modifier' : 'Nouvelle' }} Facture
                </h5>
            </div>
            <div class="card-body">
                <form wire:submit.prevent="sauvegarderFacture">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Numéro de facture</label>
                            <input type="text" class="form-control" value="{{ $factureActive ? $factureActive->numero_facture : '' }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Date</label>
                            <input type="text" class="form-control" value="{{ $factureActive ? $factureActive->date_facture->format('d/m/Y') : date('d/m/Y') }}" readonly>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nom du client</label>
                            <input type="text" class="form-control" wire:model="client_nom" placeholder="Entrez le nom du client" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Adresse du client</label>
                            <input type="text" class="form-control" wire:model="client_adresse" placeholder="Entrez l'adresse du client" required>
                        </div>
                    </div>

                    @if($factureActive && $factureActive->exists)
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Produit</label>
                                <select class="form-select" wire:model="produit_id">
                                    <option value="">Sélectionnez un produit</option>
                                    @foreach($produits as $produit)
                                        <option value="{{ $produit->id }}">{{ $produit->designation }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Quantité</label>
                                <input type="number" class="form-control" wire:model="quantite" min="1">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Prix unitaire</label>
                                <input type="number" class="form-control" wire:model="prix_unitaire" min="0" step="0.01">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-bold">&nbsp;</label>
                                <button type="button" class="btn btn-success d-block w-100" wire:click="ajouterLigne">
                                    <i class="bi bi-plus"></i> Ajouter
                                </button>
                            </div>
                        </div>
                    @endif

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Sauvegarder
                        </button>
                        <button type="button" class="btn btn-secondary" wire:click="annuler">
                            <i class="bi bi-x-circle"></i> Annuler
                        </button>
                    </div>
                </form>

                @if($factureActive && $factureActive->items && $factureActive->items->count() > 0)
                    <div class="mt-4">
                        <h5 class="fw-bold"><i class="bi bi-table"></i> Lignes de la facture</h5>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Produit</th>
                                        <th>Quantité</th>
                                        <th>Prix unitaire</th>
                                        <th>Total</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($factureActive->items as $item)
                                        <tr>
                                            <td>{{ $item->produit->designation }}</td>
                                            <td>{{ $item->quantite }}</td>
                                            <td>{{ number_format($item->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                                            <td><strong>{{ number_format($item->total, 0, ',', ' ') }} FCFA</strong></td>
                                            <td>
                                                <button class="btn btn-danger btn-sm" wire:click="supprimerLigne({{ $item->id }})">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="3" class="text-end">TOTAL GÉNÉRAL:</th>
                                        <th><strong>{{ number_format($factureActive->items->sum('total'), 0, ',', ' ') }} FCFA</strong></th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Liste des factures -->
    <div class="card shadow">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="bi bi-list-ul"></i> Liste des Factures</h5>
        </div>
        <div class="card-body">
            @if($factures && $factures->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Numéro</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($factures as $facture)
                                <tr>
                                    <td>
                                        <strong class="text-primary">{{ $facture->numero_facture }}</strong>
                                    </td>
                                    <td>{{ $facture->client_nom }}</td>
                                    <td>{{ $facture->date_facture->format('d/m/Y') }}</td>
                                    <td><strong>{{ number_format($facture->total, 0, ',', ' ') }} FCFA</strong></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-outline-primary btn-sm" wire:click="modifierFacture({{ $facture->id }})">
                                                <i class="bi bi-pencil"></i> Modifier
                                            </button>
                                            <button class="btn btn-outline-danger btn-sm" wire:click="supprimerFacture({{ $facture->id }})" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette facture ?')">
                                                <i class="bi bi-trash"></i> Supprimer
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $factures->links() }}
                </div>
            @else
                <div class="text-center py-4">
                    <i class="bi bi-receipt-cutoff text-muted" style="font-size: 3rem;"></i>
                    <h5 class="text-muted mt-2">Aucune facture trouvée</h5>
                    <p class="text-muted">Commencez par créer votre première facture.</p>
                    <button class="btn btn-primary" wire:click="nouvelleFacture">
                        <i class="bi bi-plus-circle"></i> Créer une facture
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>
