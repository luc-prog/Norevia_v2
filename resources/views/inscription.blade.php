<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Formation - NOREVIA</title>
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #1a1a1a;
            --secondary-color: #8b0000;
            --accent-color: #d4af37;
        }
        
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: var(--primary-color) !important;
        }
        
        .formation-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #000 100%);
            color: white;
            padding: 80px 0 40px;
        }
        
        .formation-card {
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: none;
        }
        
        .price-tag {
            background: var(--secondary-color);
            color: white;
            padding: 15px 25px;
            border-radius: 5px;
            font-size: 1.5rem;
            font-weight: bold;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--secondary-color), #600000);
            border: none;
            padding: 12px 30px;
        }
        
        .payment-method {
            border: 2px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .payment-method:hover,
        .payment-method.selected {
            border-color: var(--accent-color);
            background: rgba(212, 175, 55, 0.05);
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                <img src="/images/logo_norevia.png" alt="NOREVIA" class="me-2" style="height: 40px;">
                NOREVIA
            </a>
        </div>
    </nav>

    <!-- Header -->
    <div class="formation-header">
        <div class="container">
            <h1 class="display-5 fw-bold mb-3">Inscription à la formation</h1>
            <p class="lead mb-0">Finalisez votre inscription pour commencer votre apprentissage</p>
        </div>
    </div>

    <!-- Contenu -->
    <div class="container py-5">
        @auth
    <input type="hidden" name="user_id" value="{{ auth()->id() }}">
@endauth
        <div class="row">
            <!-- Informations formation -->
            <div class="col-lg-8 mb-4">
                <div class="card formation-card">
                    <div class="card-body p-4">
                        <h2 class="fw-bold mb-3">{{ $formation['titre'] }}</h2>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p><strong><i class="fas fa-clock me-2"></i> Durée :</strong> {{ $formation['duree'] }}</p>
                                <p><strong><i class="fas fa-money-bill-wave me-2"></i> Prix :</strong> {{ $formation['prix'] }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong><i class="fas fa-chart-line me-2"></i> Niveau :</strong> Tous niveaux</p>
                                <p><strong><i class="fas fa-certificate me-2"></i> Certificat :</strong> Inclus</p>
                            </div>
                        </div>
                        
                        <h5 class="fw-bold mb-3">Description</h5>
                        <p class="mb-4">{{ $formation['description'] }}</p>
                        
                        <h5 class="fw-bold mb-3">Ce que vous allez apprendre</h5>
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item"><i class="fas fa-check text-success me-2"></i> Compétences pratiques immédiatement applicables</li>
                            <li class="list-group-item"><i class="fas fa-check text-success me-2"></i> Accès aux ressources pédagogiques exclusives</li>
                            <li class="list-group-item"><i class="fas fa-check text-success me-2"></i> Support des formateurs experts</li>
                            <li class="list-group-item"><i class="fas fa-check text-success me-2"></i> Certificat de formation reconnu</li>
                            <li class="list-group-item"><i class="fas fa-check text-success me-2"></i> Accès à vie au contenu de la formation</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Formulaire d'inscription -->
            <div class="col-lg-4">
                <div class="card formation-card">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4">Finaliser l'inscription</h4>
                        
                        <!-- Prix -->
                        <div class="text-center mb-4">
                            <div class="price-tag d-inline-block mb-2">
                                {{ $formation['prix'] }}
                            </div>
                            <p class="text-muted">Prix total de la formation</p>
                        </div>
                        
                        <form id="inscriptionForm" action="{{ route('inscription.process') }}" method="POST">
                            @csrf
                            <input type="hidden" name="formation_id" value="{{ $formationId }}">
                            <input type="hidden" name="montant" value="{{ $formation['montant'] }}">
                            
                            <!-- Informations personnelles -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Prénom *</label>
                                <input type="text" class="form-control" name="prenom" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nom *</label>
                                <input type="text" class="form-control" name="nom" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email *</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Téléphone *</label>
                                <input type="tel" class="form-control" name="telephone" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Adresse *</label>
                                <input type="text" class="form-control" name="adresse" required>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Ville *</label>
                                    <input type="text" class="form-control" name="ville" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Pays *</label>
                                    <select class="form-select" name="pays" required>
                                        <option value="">Sélectionnez</option>
                                        <option value="RDC">République Démocratique du Congo</option>
                                        <option value="France">France</option>
                                        <option value="Belgique">Belgique</option>
                                        <option value="Suisse">Suisse</option>
                                        <option value="Canada">Canada</option>
                                        <option value="autre">Autre</option>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Méthodes de paiement -->
                            <div class="mb-4">
                                <h6 class="fw-bold mb-3">Méthode de paiement *</h6>
                                
                                <label class="payment-method d-block">
                                    <input type="radio" name="payment_method" value="mobile_money" required class="me-2">
                                    <i class="fas fa-mobile-alt text-success me-2"></i>
                                    <span><strong>Mobile Money</strong> (Orange Money, M-Pesa, Airtel Money)</span>
                                </label>
                                
                                <label class="payment-method d-block">
                                    <input type="radio" name="payment_method" value="carte_bancaire" class="me-2">
                                    <i class="fas fa-credit-card text-primary me-2"></i>
                                    <span><strong>Carte bancaire</strong> (Visa, Mastercard)</span>
                                </label>
                                
                                <label class="payment-method d-block">
                                    <input type="radio" name="payment_method" value="virement" class="me-2">
                                    <i class="fas fa-university text-info me-2"></i>
                                    <span><strong>Virement bancaire</strong></span>
                                </label>
                                
                                <label class="payment-method d-block">
                                    <input type="radio" name="payment_method" value="especes" class="me-2">
                                    <i class="fas fa-money-bill-wave text-warning me-2"></i>
                                    <span><strong>Paiement en espèces</strong> (sur place)</span>
                                </label>
                            </div>
                            
                            <!-- Conditions -->
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="terms_accepted" id="terms_accepted" required>
                                <label class="form-check-label" for="terms_accepted">
                                    J'accepte les <a href="#" class="text-primary">conditions générales</a> et la 
                                    <a href="#" class="text-primary">politique de confidentialité</a> *
                                </label>
                            </div>
                            
                            <!-- Bouton de soumission -->
                            <button type="submit" class="btn btn-primary w-100 btn-lg">
                                <i class="fas fa-lock me-2"></i>Confirmer l'inscription
                            </button>
                        </form>
                        
                        <!-- Garanties -->
                        <div class="mt-4 pt-4 border-top">
                            <h6 class="fw-bold mb-3"><i class="fas fa-shield-alt me-2"></i>Garanties</h6>
                            <p class="small mb-2"><i class="fas fa-check text-success me-2"></i> Paiement 100% sécurisé</p>
                            <p class="small mb-2"><i class="fas fa-check text-success me-2"></i> Support 7j/7</p>
                            <p class="small mb-0"><i class="fas fa-check text-success me-2"></i> Certificat reconnu</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <input type="hidden" name="user_id" value="{{ auth()->id() }}">


    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0">&copy; {{ date('Y') }} NOREVIA. Tous droits réservés.</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="/contact" class="text-white text-decoration-none me-3">Contact</a>
                    <a href="/mentions-legales" class="text-white text-decoration-none">Mentions légales</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        
        // Gérer la sélection des méthodes de paiement
        document.querySelectorAll('.payment-method input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.payment-method').forEach(item => {
                    item.classList.remove('selected');
                });
                
                if (this.checked) {
                    this.closest('.payment-method').classList.add('selected');
                }
            });
        });
        
        // Valider le formulaire
        document.getElementById('inscriptionForm').addEventListener('submit', function(e) {
            const methodSelected = document.querySelector('input[name="payment_method"]:checked');
            const termsAccepted = document.getElementById('terms_accepted');
            
            if (!methodSelected) {
                e.preventDefault();
                alert('Veuillez sélectionner une méthode de paiement');
                return false;
            }
            
            if (!termsAccepted || !termsAccepted.checked) {
                e.preventDefault();
                alert('Veuillez accepter les conditions générales');
                return false;
            }
            
            return true;s

        });
        
    </script>
</body>
</html>