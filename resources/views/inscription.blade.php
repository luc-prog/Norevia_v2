@extends('layouts.app')

@section('content')


<div class="container py-5">
    <!-- En-tête -->
    <div class="row mb-5">
        <div class="col text-center">
            <h1 class="display-5 fw-bold text-primary">Inscription à la Formation</h1>
            <p class="lead">Complétez votre inscription et finalisez votre paiement en toute sécurité</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0">
                <div class="card-body p-5">
                    <div class="row">
                        <!-- Récapitulatif de la formation -->
                        <div class="col-lg-5 border-end">
                            <div class="sticky-top" style="top: 20px;">
                                <h4 class="fw-bold mb-4">Récapitulatif</h4>
                                
                                <div class="formation-card bg-light rounded-3 p-4 mb-4">
                                    <div class="d-flex align-items-start mb-3">
                                        <div class="flex-shrink-0">
                                            <div class="bg-primary rounded-2 p-3 text-white">
                                                <i class="fas fa-laptop-code fa-2x"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h5 class="fw-bold mb-1" id="formation-title">Programmation Web & Mobile</h5>
                                            <p class="text-muted mb-2" id="formation-description">Apprenez HTML, CSS, JavaScript, Python, SQL et React Native</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge bg-primary" id="formation-duree">4 semaines</span>
                                                <span class="h5 text-primary mb-0" id="formation-prix">20$</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="avantages-list">
                                    <h6 class="fw-bold mb-3">Ce qui est inclus :</h6>
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-check text-success me-2"></i>
                                        <span>Accès à vie au contenu</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-check text-success me-2"></i>
                                        <span>Support personnalisé</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-check text-success me-2"></i>
                                        <span>Certification reconnue</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-check text-success me-2"></i>
                                        <span>Projets pratiques</span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-check text-success me-2"></i>
                                        <span>Communauté d'entraide</span>
                                    </div>
                                </div>

                                <div class="security-badge mt-4 text-center">
                                    <div class="d-flex justify-content-center mb-2">
                                        <i class="fas fa-lock-shield fa-2x text-success"></i>
                                    </div>
                                    <small class="text-muted">Paiement 100% sécurisé avec chiffrement SSL</small>
                                </div>
                            </div>
                        </div>

                        <!-- Formulaire d'inscription -->
                         
                        <div class="col-lg-7">
                            <form id="inscription-form" action="{{ route('inscription.process') }}" method="POST">                                @csrf
                                
                                <!-- Champ caché pour l'ID de formation -->
                                <input type="hidden" name="formation_id" id="formation_id" value="2">
                                <input type="hidden" name="montant" id="montant" value="199">
                                
                                <!-- Informations personnelles -->
                                <div class="mb-4">
                                    <h4 class="fw-bold mb-3">Informations personnelles</h4>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="prenom" class="form-label fw-semibold">Prénom *</label>
                                            <input type="text" class="form-control" id="prenom" name="prenom" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="nom" class="form-label fw-semibold">Nom *</label>
                                            <input type="text" class="form-control" id="nom" name="nom" required>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label fw-semibold">Email *</label>
                                            <input type="email" class="form-control" id="email" name="email" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="telephone" class="form-label fw-semibold">Téléphone *</label>
                                            <input type="tel" class="form-control" id="telephone" name="telephone" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="adresse" class="form-label fw-semibold">Adresse complète *</label>
                                        <input type="text" class="form-control" id="adresse" name="adresse" required>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="ville" class="form-label fw-semibold">Ville *</label>
                                            <input type="text" class="form-control" id="ville" name="ville" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="pays" class="form-label fw-semibold">Pays *</label>
                                            <select class="form-select" id="pays" name="pays" required>
                                                <option value="">Sélectionnez votre pays</option>
                                                <option value="RDC">République Démocratique du Congo</option>
                                                <option value="France">France</option>
                                                <option value="Belgique">Belgique</option>
                                                <option value="Canada">Canada</option>
                                                <option value="Suisse">Suisse</option>
                                                <option value="autre">Autre</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                               <!-- Informations de paiement - Version simplifiée -->
<div class="mb-4">
    <h4 class="fw-bold mb-3">Méthode de règlement</h4>
    
    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        <small>Vous pourrez régler votre formation plus tard. Notre équipe vous contactera pour finaliser l'inscription.</small>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Comment souhaitez-vous régler ? *</label>
        <select class="form-select" name="payment_method" required>
            <option value="">Choisissez une option</option>
            <option value="especes">Paiement en espèces</option>
            <option value="mobile_money">Mobile Money</option>
            <option value="virement">Virement bancaire</option>
            <option value="a_la_formation">Paiement au début de la formation</option>
        </select>
    </div>
</div>

                                <!-- Conditions et validation -->
                                <div class="mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="conditions" required>
                                        <label class="form-check-label" for="conditions">
                                            J'accepte les <a href="#" class="text-primary">conditions générales</a> et la <a href="#" class="text-primary">politique de confidentialité</a> *
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="newsletter">
                                        <label class="form-check-label" for="newsletter">
                                            Je souhaite recevoir les actualités et offres spéciales de NOREVIA
                                        </label>
                                    </div>
                                </div>

                                <!-- Bouton de soumission -->
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg py-3" id="submit-btn">
                                        <i class="fas fa-lock me-2"></i>
                                        Payer <span id="total-amount">5000FC</span> et confirmer mon inscription
                                    </button>
                                </div>

                                <div class="text-center mt-3">
                                    <small class="text-muted">
                                        <i class="fas fa-shield-alt me-1"></i>
                                        Transaction sécurisée - SSL encrypté
                                    </small>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.payment-section {
    transition: all 0.3s ease;
}

.sticky-top {
    position: sticky;
    z-index: 10;
}

.formation-card {
    border-left: 4px solid #3498db;
}

.security-badge {
    padding: 15px;
    background: #f8f9fa;
    border-radius: 10px;
    border: 1px solid #e9ecef;
}

.input-group-text {
    background: #f8f9fa;
}

.form-control:focus, .form-select:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
}

.btn-primary {
    background: linear-gradient(135deg, #3498db, #2980b9);
    border: none;
    font-weight: 600;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestion des méthodes de paiement
    const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
    const cardSection = document.getElementById('card-payment');
    const mobileSection = document.getElementById('mobile-money-payment');

    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            if (this.value === 'card') {
                cardSection.style.display = 'block';
                mobileSection.style.display = 'none';
            } else {
                cardSection.style.display = 'none';
                mobileSection.style.display = 'block';
            }
        });
    });

    // Récupération des données de la formation depuis l'URL
    const urlParams = new URLSearchParams(window.location.search);
    const formationId = urlParams.get('formation');
    
    if (formationId) {
        const formations = {
            '1': { 
                titre: 'Initiation à l\'informatique', 
                prix: 'Gratuit', 
                duree: '2 semaines', 
                description: 'Maîtrisez les bases essentielles de l\'informatique moderne',
                montant: 0
            },
            '2': { 
                titre: 'Programmation Web & Mobile', 
                prix: '199€', 
                duree: '4 semaines', 
                description: 'Apprenez HTML, CSS, JavaScript, Python, SQL et React Native',
                montant: 199
            },
            '3': { 
                titre: 'Marketing Digital & E-commerce', 
                prix: '149€', 
                duree: '3 semaines', 
                description: 'Développez votre présence en ligne et maîtrisez les stratégies de vente digitale',
                montant: 149
            }
        };

        const formation = formations[formationId];
        if (formation) {
            document.getElementById('formation-title').textContent = formation.titre;
            document.getElementById('formation-description').textContent = formation.description;
            document.getElementById('formation-duree').textContent = formation.duree;
            document.getElementById('formation-prix').textContent = formation.prix;
            document.getElementById('total-amount').textContent = formation.prix;
            document.getElementById('formation_id').value = formationId;
            document.getElementById('montant').value = formation.montant;
        }
    }

    // Formatage du numéro de carte
    const cardNumber = document.getElementById('card_number');
    if (cardNumber) {
        cardNumber.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
            let matches = value.match(/\d{4,16}/g);
            let match = matches && matches[0] || '';
            let parts = [];
            
            for (let i = 0; i < match.length; i += 4) {
                parts.push(match.substring(i, i + 4));
            }
            
            if (parts.length) {
                e.target.value = parts.join(' ');
            } else {
                e.target.value = value;
            }
        });
    }

    // Formatage de la date d'expiration
    const expiryDate = document.getElementById('expiry_date');
    if (expiryDate) {
        expiryDate.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                e.target.value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
        });
    }
});
</script>
@endsection