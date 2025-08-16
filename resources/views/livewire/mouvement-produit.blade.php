<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold text-primary"><i class="bi bi-box-seam"></i> Mouvements du produit</h3>
        <span class="badge bg-info fs-6">Total : {{ $mouvements->count() }}</span>
    </div>
    <form wire:submit.prevent="store" class="mb-4 p-3 rounded shadow-sm bg-light">
        <div class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label">Type</label>
                <select class="form-select" wire:model="type">
                    <option value="">Type</option>
                    <option value="entree">Entrée</option>
                    <option value="sortie">Sortie</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Quantité</label>
                <input type="number" class="form-control" placeholder="Quantité" wire:model="quantite" min="1">
            </div>
            <div class="col-md-4">
                <label class="form-label">Notes</label>
                <input type="text" class="form-control" placeholder="Notes (optionnel)" wire:model="notes">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-success w-100"><i class="bi bi-plus-circle"></i> Valider</button>
            </div>
        </div>
    </form>

    <div class="row g-3">
        @forelse($mouvements as $mvt)
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm border-{{ $mvt->type === 'entree' ? 'success' : 'danger' }}">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span class="fw-bold">
                            <i class="bi {{ $mvt->type === 'entree' ? 'bi-arrow-down-circle text-success' : 'bi-arrow-up-circle text-danger' }}"></i>
                            {{ ucfirst($mvt->type) }}
                        </span>
                        <span class="badge bg-{{ $mvt->type === 'entree' ? 'success' : 'danger' }} fs-6">{{ $mvt->quantite }}</span>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <i class="bi bi-calendar-event"></i> <span class="text-muted">{{ \Carbon\Carbon::parse($mvt->date_mouvement)->format('d/m/Y H:i') }}</span>
                        </div>
                        @if($mvt->notes)
                            <div class="mb-2">
                                <i class="bi bi-chat-left-text"></i> <span>{{ $mvt->notes }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary rounded shadow-sm">Aucun mouvement pour ce produit.</div>
            </div>
        @endforelse
    </div>

    <!-- Design CSS -->
    <style>
    .card, .list-group-item, .form-control, .form-select {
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
    .form-label {
      font-weight: 500;
    }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</div>
