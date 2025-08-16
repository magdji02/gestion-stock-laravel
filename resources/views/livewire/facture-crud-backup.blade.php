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
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Nom du client <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" wire:model="client_nom" placeholder="Nom du client">
                            @error('client_nom') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Adresse du client</label>
                        <textarea class="form-control" wire:model="client_adresse" rows="2" placeholder="Adresse du client"></textarea>
                        @error('client_adresse') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Sauvegarder
                        </button>
                        <button type="button" class="btn btn-secondary" wire:click="resetForm">
                            <i class="bi bi-x-circle"></i> Annuler
                        </button>
                    </div>
                </form>

                @if($factureActive && $factureActive->exists)
                    <hr class="my-4">
                    
                    <h5 class="fw-bold mb-3"><i class="bi bi-list-ul"></i> Ajouter une ligne</h5>
                    <form wire:submit.prevent="ajouterLigne">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label">Produit</label>
                                <select class="form-select" wire:model.live="produit_id">
                                    <option value="">Sélectionner un produit</option>
                                    @foreach($produits as $produit)
                                        <option value="{{ $produit->id }}">{{ $produit->designation }} (Stock: {{ $produit->quantite }})</option>
                                    @endforeach
                                </select>
                                @error('produit_id') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Quantité</label>
                                <input type="number" class="form-control" wire:model="quantite" min="1">
                                @error('quantite') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Prix unitaire (FCFA)</label>
                                <input type="number" class="form-control" wire:model="prix_unitaire" min="0" step="1">
                                @error('prix_unitaire') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-plus-circle"></i> Ajouter
                                </button>
                            </div>
                        </div>
                    </form>

                    @if($factureActive->items->count() > 0)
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
                                                <td>{{ number_format($item->total_ligne, 0, ',', ' ') }} FCFA</td>
                                                <td>
                                                    <button class="btn btn-sm btn-danger" wire:click="supprimerLigne({{ $item->id }})">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-secondary">
                                        <tr class="fw-bold">
                                            <th colspan="3">TOTAL</th>
                                            <th class="text-primary">{{ number_format($factureActive->total, 0, ',', ' ') }} FCFA</th>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            
                            <div class="mt-3">
                                <div class="d-flex gap-2 flex-wrap">
                                    <button class="btn btn-warning" wire:click="ouvrirEnvoiForm({{ $factureActive->id }})">
                                        <i class="bi bi-send"></i> Envoyer à un numéro
                                    </button>
                                    <button class="btn btn-success" wire:click="envoyerWhatsApp({{ $factureActive->id }})">
                                        <i class="bi bi-whatsapp"></i> Partager WhatsApp
                                    </button>
                                    <button class="btn btn-danger" onclick="window.open('/facture/{{ $factureActive->id }}/pdf', '_blank')">
                                        <i class="bi bi-file-earmark-pdf"></i> Télécharger PDF
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    @endif

    @if(!$showForm)
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="bi bi-list"></i> Liste des Factures</h5>
                    </div>
                    <div class="card-body">
                        @if($factures->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Numéro</th>
                                            <th>Client</th>
                                            <th>Date</th>
                                            <th>Total</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($factures as $facture)
                                            <tr>
                                                <td>
                                                    <a href="#" wire:click="voirDetails({{ $facture->id }})" class="text-decoration-none fw-bold text-primary">
                                                        {{ $facture->numero_facture }}
                                                    </a>
                                                </td>
                                                <td>{{ $facture->client_nom }}</td>
                                                <td>{{ $facture->date_facture->format('d/m/Y') }}</td>
                                                <td><strong>{{ number_format($facture->total, 0, ',', ' ') }} FCFA</strong></td>
                                                <td>
                                                    <span class="badge bg-{{ $facture->statut === 'brouillon' ? 'secondary' : ($facture->statut === 'envoyee' ? 'warning' : 'success') }}">
                                                        {{ ucfirst($facture->statut) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <button class="btn btn-outline-info" onclick="window.open('/facture/{{ $facture->id }}/pdf', '_blank')" title="Télécharger PDF">
                                                            <i class="bi bi-file-earmark-pdf"></i>
                                                        </button>
                                                        <button class="btn btn-outline-primary" wire:click="editerFacture({{ $facture->id }})" title="Modifier">
                                                            <i class="bi bi-pencil"></i>
                                                        </button>
                                                        <button class="btn btn-outline-warning" wire:click="ouvrirEnvoiForm({{ $facture->id }})" title="Envoyer à un numéro spécifique">
                                                            <i class="bi bi-send"></i>
                                                        </button>
                                                        <button class="btn btn-outline-success" wire:click="envoyerWhatsApp({{ $facture->id }})" title="Partager via WhatsApp (copie le message)">
                                                            <i class="bi bi-whatsapp"></i>
                                                        </button>
                                                        <button class="btn btn-outline-danger" wire:click="supprimerFacture({{ $facture->id }})" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette facture ?')" title="Supprimer">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="bi bi-receipt-cutoff fs-1 text-muted"></i>
                                <p class="text-muted mt-2">Aucune facture créée pour le moment.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card shadow">
                    @if($factureSelectionnee)
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="bi bi-receipt"></i> Détails Facture</h5>
                            <button class="btn btn-sm btn-outline-light" wire:click="fermerDetails">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <h6 class="fw-bold text-primary">{{ $factureSelectionnee->numero_facture }}</h6>
                                <small class="text-muted">{{ $factureSelectionnee->date_facture->format('d/m/Y à H:i') }}</small>
                            </div>

                            <div class="mb-3">
                                <h6 class="fw-bold">📋 Informations Client</h6>
                                <p class="mb-1"><strong>{{ $factureSelectionnee->client_nom }}</strong></p>
                                @if($factureSelectionnee->client_adresse)
                                    <p class="text-muted small mb-0">{{ $factureSelectionnee->client_adresse }}</p>
                                @endif
                            </div>

                            <div class="mb-3">
                                <h6 class="fw-bold">📦 Articles ({{ $factureSelectionnee->items->count() }})</h6>
                                <div class="border rounded p-2" style="max-height: 200px; overflow-y: auto;">
                                    @foreach($factureSelectionnee->items as $item)
                                        <div class="d-flex justify-content-between align-items-center py-1 {{ !$loop->last ? 'border-bottom' : '' }}">
                                            <div>
                                                <div class="fw-bold small">{{ $item->produit->designation }}</div>
                                                <div class="text-muted small">
                                                    {{ $item->quantite }} × {{ number_format($item->prix_unitaire, 0, ',', ' ') }} FCFA
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <div class="fw-bold small">{{ number_format($item->total_ligne, 0, ',', ' ') }} FCFA</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded">
                                    <span class="fw-bold">💰 TOTAL</span>
                                    <span class="fw-bold text-success fs-5">{{ number_format($factureSelectionnee->total, 0, ',', ' ') }} FCFA</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <span class="badge bg-{{ $factureSelectionnee->statut === 'brouillon' ? 'secondary' : ($factureSelectionnee->statut === 'envoyee' ? 'warning' : 'success') }} fs-6">
                                    {{ ucfirst($factureSelectionnee->statut) }}
                                </span>
                            </div>

                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-primary btn-sm" wire:click="editerFacture({{ $factureSelectionnee->id }})">
                                    <i class="bi bi-pencil"></i> Modifier
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="window.open('/facture/{{ $factureSelectionnee->id }}/pdf', '_blank')">
                                    <i class="bi bi-file-earmark-pdf"></i> Télécharger PDF
                                </button>
                                <button class="btn btn-warning btn-sm" wire:click="ouvrirEnvoiForm({{ $factureSelectionnee->id }})">
                                    <i class="bi bi-send"></i> Envoyer à un numéro
                                </button>
                                <button class="btn btn-success btn-sm" wire:click="envoyerWhatsApp({{ $factureSelectionnee->id }})">
                                    <i class="bi bi-whatsapp"></i> Partager WhatsApp
                                </button>
                            </div>
                        </div>
                    @else
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Statistiques</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span>Total Factures:</span>
                                    <strong>{{ $factures->count() }}</strong>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span>Chiffre d'affaires:</span>
                                    <strong>{{ number_format($factures->sum('total'), 0, ',', ' ') }} FCFA</strong>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span>Factures en brouillon:</span>
                                    <strong>{{ $factures->where('statut', 'brouillon')->count() }}</strong>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span>Factures envoyées:</span>
                                    <strong>{{ $factures->where('statut', 'envoyee')->count() }}</strong>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex justify-content-between">
                                    <span>Factures payées:</span>
                                    <strong>{{ $factures->where('statut', 'payee')->count() }}</strong>
                                </div>
                            </div>
                            
                            <hr>
                            <div class="text-center">
                                <small class="text-muted">
                                    <i class="bi bi-info-circle"></i> 
                                    Cliquez sur un numéro de facture pour voir les détails
                                </small>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Modal d'envoi direct de facture -->
    @if($showEnvoiForm && $factureAEnvoyer)
        <div class="modal fade show d-block" style="background-color: rgba(0,0,0,0.5);" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title">
                            <i class="bi bi-send"></i> Envoyer Facture {{ $factureAEnvoyer->numero_facture }}
                        </h5>
                        <button type="button" class="btn-close" wire:click="fermerEnvoiForm"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <!-- Informations facture -->
                            <div class="col-md-6">
                                <div class="card border-info">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="mb-0"><i class="bi bi-receipt"></i> Détails de la facture</h6>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>Numéro:</strong> {{ $factureAEnvoyer->numero_facture }}</p>
                                        <p><strong>Client:</strong> {{ $factureAEnvoyer->client_nom }}</p>
                                        <p><strong>Date:</strong> {{ $factureAEnvoyer->date_facture->format('d/m/Y') }}</p>
                                        <p><strong>Total:</strong> <span class="text-success fw-bold">{{ number_format($factureAEnvoyer->total, 0, ',', ' ') }} FCFA</span></p>
                                        <p><strong>Articles:</strong> {{ $factureAEnvoyer->items->count() }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Formulaire d'envoi -->
                            <div class="col-md-6">
                                <form wire:submit.prevent="envoyerFactureDirecte">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-phone"></i> Numéro du client *
                                        </label>
                                        <input type="tel" 
                                               class="form-control @error('numeroClient') is-invalid @enderror" 
                                               wire:model="numeroClient" 
                                               placeholder="Ex: 77 123 45 67 ou +221771234567"
                                               required>
                                        @error('numeroClient') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                        <small class="form-text text-muted">
                                            Formats acceptés: 77123456, +221771234567, 0771234567
                                        </small>
                                        
                                        @if($numeroClient)
                                            <div class="mt-2 p-2 bg-info text-white rounded small">
                                                📱 Numéro formaté: +{{ preg_replace('/[^0-9]/', '', $numeroClient) }}
                                                @if(substr(preg_replace('/[^0-9]/', '', $numeroClient), 0, 1) === '0')
                                                    → +221{{ substr(preg_replace('/[^0-9]/', '', $numeroClient), 1) }}
                                                @elseif(!str_starts_with(preg_replace('/[^0-9]/', '', $numeroClient), '221') && strlen(preg_replace('/[^0-9]/', '', $numeroClient)) >= 8)
                                                    → +221{{ preg_replace('/[^0-9]/', '', $numeroClient) }}
                                                @endif
                                            </div>
                                        @endif
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-chat-text"></i> Message personnalisé (optionnel)
                                        </label>
                                        <textarea class="form-control" 
                                                  wire:model="messagePersonnalise" 
                                                  rows="3" 
                                                  placeholder="Bonjour, veuillez trouver ci-joint votre facture..."></textarea>
                                        <small class="form-text text-muted">
                                            Ce message sera ajouté avant les détails de la facture.
                                        </small>
                                    </div>

                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-success">
                                            <i class="bi bi-whatsapp"></i> Envoyer via WhatsApp
                                        </button>
                                        <button type="button" class="btn btn-secondary" wire:click="fermerEnvoiForm">
                                            <i class="bi bi-x-circle"></i> Annuler
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Aperçu du message -->
                        <div class="mt-4">
                            <div class="card border-success">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0"><i class="bi bi-eye"></i> Aperçu du message WhatsApp</h6>
                                </div>
                                <div class="card-body bg-light" style="font-family: monospace; font-size: 11px; white-space: pre-line;">
                                    @if($messagePersonnalise){{ $messagePersonnalise }}

@endif🧾 FACTURE #{{ $factureAEnvoyer->numero_facture }}

📅 Date: {{ $factureAEnvoyer->date_facture->format('d/m/Y à H:i') }}
👤 Client: {{ $factureAEnvoyer->client_nom }}
@if($factureAEnvoyer->client_adresse)📍 Adresse: {{ $factureAEnvoyer->client_adresse }}
@endif

📦 DÉTAILS DES ARTICLES:
@foreach($factureAEnvoyer->items as $index => $item){{ $index + 1 }}. {{ $item->produit->designation }}
   Quantité: {{ $item->quantite }} × {{ number_format($item->prix_unitaire, 0, ',', ' ') }} FCFA
   Total: {{ number_format($item->total_ligne, 0, ',', ' ') }} FCFA

@endforeach💰 MONTANT TOTAL: {{ number_format($factureAEnvoyer->total, 0, ',', ' ') }} FCFA

📄 Télécharger en PDF: {{ url('/facture/' . $factureAEnvoyer->id . '/pdf') }}

🙏 Merci pour votre confiance !
📞 Pour toute question: +221 708 607 050
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Design CSS -->
    <style>
        .card {
            border-radius: 1rem;
        }
        .card:hover {
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
            transition: all 0.2s;
        }
        .btn {
            border-radius: 0.5rem;
        }
        .table th, .table td {
            vertical-align: middle;
        }
    </style>
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</div>

<script>
    window.addEventListener('openWhatsApp', event => {
        window.open(event.detail, '_blank');
    });

    window.addEventListener('partagerWhatsApp', event => {
        const message = event.detail;
        
        // Méthode 1: Essayer l'API de partage native du navigateur
        if (navigator.share) {
            navigator.share({
                title: 'Facture - Gestion Stock',
                text: message
            }).then(() => {
                console.log('Partage réussi');
            }).catch((error) => {
                console.log('Erreur de partage:', error);
                // Fallback vers WhatsApp
                fallbackWhatsApp(message);
            });
        } else {
            // Fallback: Copier dans le presse-papiers et ouvrir WhatsApp
            fallbackWhatsApp(message);
        }
    });

    function fallbackWhatsApp(message) {
        // Copier le message dans le presse-papiers
        navigator.clipboard.writeText(message).then(() => {
            // Afficher une notification
            showNotification('Message copié! Ouvrez WhatsApp et collez le message.');
            
            // Essayer d'ouvrir WhatsApp
            const isMobile = /Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
            
            if (isMobile) {
                // Sur mobile, essayer d'ouvrir l'app WhatsApp
                window.location.href = 'whatsapp://';
                
                // Fallback vers WhatsApp Web après 2 secondes
                setTimeout(() => {
                    window.open('https://web.whatsapp.com/', '_blank');
                }, 2000);
            } else {
                // Sur desktop, ouvrir WhatsApp Web
                window.open('https://web.whatsapp.com/', '_blank');
            }
        }).catch(() => {
            // Si le clipboard ne marche pas, afficher le message dans une popup
            showMessageModal(message);
        });
    }

    function showNotification(text) {
        // Créer une notification toast
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            padding: 15px 20px;
            border-radius: 5px;
            z-index: 9999;
            font-family: Arial, sans-serif;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        `;
        notification.textContent = text;
        document.body.appendChild(notification);
        
        // Supprimer après 5 secondes
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 5000);
    }

    function showMessageModal(message) {
        // Créer un modal avec le message à copier
        const modal = document.createElement('div');
        modal.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
        `;
        
        const content = document.createElement('div');
        content.style.cssText = `
            background: white;
            padding: 20px;
            border-radius: 10px;
            max-width: 500px;
            width: 90%;
            max-height: 80%;
            overflow-y: auto;
        `;
        
        content.innerHTML = `
            <h5 style="margin-bottom: 15px;">Message de la facture</h5>
            <textarea style="width: 100%; height: 200px; margin-bottom: 15px; padding: 10px; border: 1px solid #ddd; border-radius: 5px;" readonly>${message}</textarea>
            <div style="text-align: center;">
                <button onclick="copyAndCloseModal(this)" style="background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; margin-right: 10px; cursor: pointer;">Copier le message</button>
                <button onclick="closeModal(this)" style="background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Fermer</button>
            </div>
            <p style="margin-top: 10px; font-size: 12px; color: #666; text-align: center;">
                Après avoir copié, ouvrez WhatsApp et collez le message à votre destinataire.
            </p>
        `;
        
        modal.appendChild(content);
        document.body.appendChild(modal);
        
        // Fermer en cliquant à l'extérieur
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                document.body.removeChild(modal);
            }
        });
    }

    function copyAndCloseModal(button) {
        const textarea = button.parentElement.parentElement.querySelector('textarea');
        textarea.select();
        document.execCommand('copy');
        showNotification('Message copié! Ouvrez WhatsApp et collez-le.');
        closeModal(button);
    }

    function closeModal(button) {
        const modal = button.closest('[style*="position: fixed"]');
        document.body.removeChild(modal);
    }
</script>
