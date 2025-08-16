<div class="container-fluid py-4">
    <!-- Header avec titre -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-primary fw-bold mb-1">
                <i class="bi bi-gear me-2"></i>Paramètres de l'entreprise
            </h2>
            <p class="text-muted mb-0">Configurez les informations de votre entreprise</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Retour au dashboard
        </a>
    </div>

    <!-- Messages d'alerte -->
    @if(session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Formulaire des paramètres -->
    <div class="row">
        <div class="col-lg-8">
            <form wire:submit.prevent="save">
                <!-- Informations générales -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-building me-2"></i>Informations générales
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nom_entreprise" class="form-label fw-bold">
                                    Nom de l'entreprise <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('nom_entreprise') is-invalid @enderror" 
                                       id="nom_entreprise" wire:model="nom_entreprise" placeholder="Ex: Mon Entreprise SARL">
                                @error('nom_entreprise')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="siret" class="form-label fw-bold">SIRET / NIN</label>
                                <input type="text" class="form-control @error('siret') is-invalid @enderror" 
                                       id="siret" wire:model="siret" placeholder="Ex: 12345678901234">
                                @error('siret')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" wire:model="description" rows="3" 
                                      placeholder="Décrivez votre activité..."></textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Adresse -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-geo-alt me-2"></i>Adresse
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="adresse" class="form-label fw-bold">Adresse complète</label>
                            <textarea class="form-control @error('adresse') is-invalid @enderror" 
                                      id="adresse" wire:model="adresse" rows="2" 
                                      placeholder="Ex: 123 Rue de la République"></textarea>
                            @error('adresse')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="ville" class="form-label fw-bold">Ville</label>
                                <input type="text" class="form-control @error('ville') is-invalid @enderror" 
                                       id="ville" wire:model="ville" placeholder="Ex: Dakar">
                                @error('ville')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="code_postal" class="form-label fw-bold">Code postal</label>
                                <input type="text" class="form-control @error('code_postal') is-invalid @enderror" 
                                       id="code_postal" wire:model="code_postal" placeholder="Ex: 10000">
                                @error('code_postal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="pays" class="form-label fw-bold">Pays</label>
                                <select class="form-select @error('pays') is-invalid @enderror" 
                                        id="pays" wire:model="pays">
                                    <option value="">Sélectionner un pays</option>
                                    <option value="Sénégal">Sénégal</option>
                                    <option value="Mali">Mali</option>
                                    <option value="Burkina Faso">Burkina Faso</option>
                                    <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                                    <option value="Niger">Niger</option>
                                    <option value="Guinée">Guinée</option>
                                    <option value="France">France</option>
                                    <option value="Autre">Autre</option>
                                </select>
                                @error('pays')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-telephone me-2"></i>Informations de contact
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="telephone" class="form-label fw-bold">Téléphone</label>
                                <input type="tel" class="form-control @error('telephone') is-invalid @enderror" 
                                       id="telephone" wire:model="telephone" placeholder="Ex: +221 77 123 45 67">
                                @error('telephone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="email" class="form-label fw-bold">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" wire:model="email" placeholder="Ex: contact@monentreprise.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="site_web" class="form-label fw-bold">Site web</label>
                                <input type="url" class="form-control @error('site_web') is-invalid @enderror" 
                                       id="site_web" wire:model="site_web" placeholder="Ex: https://www.monentreprise.com">
                                @error('site_web')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Paramètres financiers -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="bi bi-currency-exchange me-2"></i>Paramètres financiers
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="devise" class="form-label fw-bold">Devise par défaut</label>
                                <select class="form-select @error('devise') is-invalid @enderror" 
                                        id="devise" wire:model="devise">
                                    <option value="FCFA">Franc CFA (FCFA)</option>
                                    <option value="EUR">Euro (EUR)</option>
                                    <option value="USD">Dollar US (USD)</option>
                                    <option value="MAD">Dirham marocain (MAD)</option>
                                    <option value="TND">Dinar tunisien (TND)</option>
                                </select>
                                @error('devise')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tva_defaut" class="form-label fw-bold">TVA par défaut (%)</label>
                                <input type="number" class="form-control @error('tva_defaut') is-invalid @enderror" 
                                       id="tva_defaut" wire:model="tva_defaut" 
                                       placeholder="Ex: 18" min="0" max="100" step="0.01">
                                @error('tva_defaut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Logo -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-image me-2"></i>Logo de l'entreprise
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="logo" class="form-label fw-bold">Charger un logo</label>
                            <input type="file" class="form-control @error('logo') is-invalid @enderror" 
                                   id="logo" wire:model="logo" accept="image/*">
                            <div class="form-text">
                                Formats acceptés: JPG, PNG, GIF. Taille maximum: 2MB
                            </div>
                            @error('logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if ($logo)
                            <div class="mt-3">
                                <p class="text-muted">Aperçu :</p>
                                <img src="{{ $logo->temporaryUrl() }}" class="img-thumbnail" style="max-height: 100px;">
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Boutons -->
                <div class="d-flex gap-3 mb-4">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-check-circle me-2"></i>Enregistrer les modifications
                    </button>
                    <button type="button" wire:click="loadSettings" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-arrow-clockwise me-2"></i>Réinitialiser
                    </button>
                </div>
            </form>
        </div>

        <!-- Panneau d'aide -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0 text-primary">
                        <i class="bi bi-info-circle me-2"></i>Aide et conseils
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="fw-bold">💡 Conseils pour le logo</h6>
                        <ul class="small text-muted">
                            <li>Utilisez une image carrée ou rectangulaire</li>
                            <li>Résolution recommandée: 300x300px minimum</li>
                            <li>Format PNG pour la transparence</li>
                        </ul>
                    </div>

                    <div class="mb-3">
                        <h6 class="fw-bold">📞 Informations de contact</h6>
                        <p class="small text-muted">
                            Ces informations apparaîtront sur vos factures et documents officiels.
                        </p>
                    </div>

                    <div class="mb-3">
                        <h6 class="fw-bold">💰 Paramètres financiers</h6>
                        <p class="small text-muted">
                            La devise et la TVA seront utilisées par défaut pour tous les nouveaux produits et factures.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .card {
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        }

        .form-control:focus, .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }

        .btn {
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .card-header {
            border-radius: 12px 12px 0 0 !important;
        }

        .form-label {
            color: #495057;
        }

        .text-danger {
            color: #dc3545 !important;
        }

        .img-thumbnail {
            border-radius: 8px;
        }
    </style>
</div>
