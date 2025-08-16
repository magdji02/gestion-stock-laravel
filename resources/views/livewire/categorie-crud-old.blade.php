<div class="container mt-4">
    <h2>Gestion des Catégories</h2>
    <form wire:submit.prevent="{{ $selected_id ? 'update' : 'store' }}" class="mb-4">
        <div class="row">
            <div class="col-md-4">
                <input type="text" class="form-control" placeholder="Nom de la catégorie" wire:model="nom">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">
                    {{ $selected_id ? 'Modifier' : 'Ajouter' }}
                </button>
                <button type="button" class="btn btn-secondary" wire:click="resetInputFields">Annuler</button>
            </div>
        </div>
    </form>
    <form wire:submit.prevent class="row mb-3">
        <div class="col-md-6">
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Rechercher une catégorie..." wire:model.lazy="searchCategorie">
                <button class="btn btn-outline-secondary" type="submit">Rechercher</button>
            </div>
        </div>
    </form>
    <div class="row mt-4">
        @foreach($categories as $cat)
            <div class="col-md-4 mb-3">
                <div class="card h-100 {{ $selectedCategorie === $cat->id ? 'border-primary' : '' }}" style="cursor:pointer;" wire:click="showProduits({{ $cat->id }})">
                    <div class="card-body">
                        <h5 class="card-title">{{ $cat->nom }}</h5>
                        <p class="card-text">{{ $cat->produits->count() }} produit(s)</p>
                        <button class="btn btn-sm btn-info me-2" wire:click.stop="edit({{ $cat->id }})">Modifier</button>
                        <button class="btn btn-sm btn-danger" wire:click.stop="delete({{ $cat->id }})">Supprimer</button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if($selectedCategorie && count($produits))
        <div class="mt-4">
            <h4>Produits de la catégorie sélectionnée</h4>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Désignation</th>
                        <th>Référence</th>
                        <th>Quantité</th>
                        <th>Prix achat</th>
                        <th>Prix vente</th>
                        <th>Seuil alerte</th>
                        <th>Alerte active</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($produits as $prod)
                        <tr style="cursor:pointer;" wire:click="showMouvements({{ $prod->id }})">
                            <td>{{ $prod->designation }}</td>
                            <td>{{ $prod->reference }}</td>
                            <td>{{ $prod->quantite }}</td>
                            <td>{{ number_format($prod->prix_achat, 0, ',', ' ') }} FCFA</td>
                            <td>{{ number_format($prod->prix_vente, 0, ',', ' ') }} FCFA</td>
                            <td>{{ $prod->seuil_alerte }}</td>
                            <td>
                                <span class="badge bg-{{ $prod->alerte_active ? 'danger' : 'secondary' }}">{{ $prod->alerte_active ? 'Alerte' : 'OK' }}</span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">Voir mouvements</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if($selectedProduit && count($mouvements))
        <div class="mt-4">
            <h5><i class="bi bi-arrow-left-right text-primary"></i> Mouvements du produit sélectionné</h5>
            <ul class="list-group">
                @foreach($mouvements as $mvt)
                    <li class="list-group-item rounded shadow-sm mb-2">
                        <strong><i class="bi {{ $mvt->type === 'entree' ? 'bi-arrow-down-circle text-success' : 'bi-arrow-up-circle text-danger' }}"></i> {{ ucfirst($mvt->type) }}</strong> - <span class="badge bg-{{ $mvt->type === 'entree' ? 'success' : 'danger' }}">{{ $mvt->quantite }}</span>
                        <span class="text-muted ms-2"><i class="bi bi-calendar-event"></i> {{ $mvt->date_mouvement }}</span>
                        @if($mvt->notes)
                            <br><small class="text-secondary"><i class="bi bi-chat-left-text"></i> {{ $mvt->notes }}</small>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
    <!-- Design CSS -->
    <style>
    .card, .list-group-item, .table {
      border-radius: 1rem;
    }
    .card:hover, .list-group-item:hover {
      box-shadow: 0 8px 24px rgba(0,0,0,0.10);
      transform: scale(1.02);
      transition: all 0.2s;
    }
    .btn {
      border-radius: 0.5rem;
    }
    .table th, .table td {
      vertical-align: middle;
    }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</div>
