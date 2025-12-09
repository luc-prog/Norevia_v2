<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Formations - NOREVIA</title>
    
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #1a1a1a;
            --secondary-color: #8b0000;
            --accent-color: #d4af37;
            --text-light: #e8e6e3;
            --text-muted: #a0a0a0;
            --bg-dark: #0d0d0d;
            --bg-card: #2a2a2a;
            --border-color: #444;
        }
        
        body {
            background-color: var(--bg-dark);
            color: var(--text-light) !important; /* Force le texte clair */
            font-family: 'Noto Sans JP', sans-serif;
            line-height: 1.6;
            min-height: 100vh;
            padding-top: 80px;
        }
        
        /* Force toutes les couleurs de texte à être claires */
        h1, h2, h3, h4, h5, h6, p, span, div, small, .text-light, .text-muted {
            color: var(--text-light) !important;
        }
        
        .text-muted {
            color: var(--text-muted) !important;
        }
        
        .navbar {
            background: linear-gradient(135deg, rgba(26,26,26,0.95) 0%, rgba(0,0,0,0.9) 100%) !important;
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--border-color);
        }
        
        .formation-card {
            background: var(--bg-card);
            border-radius: 8px;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            margin-bottom: 20px;
            overflow: hidden;
        }
        
        .formation-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            border-color: var(--secondary-color);
        }
        
        /* Style pour le titre de formation */
        .formation-title {
            color: var(--text-light) !important;
            font-weight: 700;
            font-size: 1.25rem;
            margin-bottom: 8px;
            text-shadow: 0 1px 2px rgba(0,0,0,0.5);
        }
        
        /* Amélioration des badges */
        .badge {
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
        }
        
        .badge-warning {
            background-color: #f59e0b !important;
            color: #000 !important;
        }
        
        .badge-primary {
            background-color: #3b82f6 !important;
            color: white !important;
        }
        
        .badge-success {
            background-color: #10b981 !important;
            color: white !important;
        }
        
        .badge-secondary {
            background-color: #6b7280 !important;
            color: white !important;
        }
        
        /* Conteneur d'information */
        .info-container {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 6px;
            padding: 15px;
            margin: 15px 0;
        }
        
        .info-label {
            color: var(--text-muted) !important;
            font-size: 0.85rem;
            margin-bottom: 2px;
        }
        
        .info-value {
            color: var(--text-light) !important;
            font-weight: 500;
            font-size: 1rem;
        }
        
        /* Barre de progression améliorée */
        .progression-section {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
        }
        
        .progression-label {
            color: var(--text-light) !important;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .progression-value {
            color: var(--accent-color) !important;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .progression-bar {
            height: 10px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 5px;
            overflow: hidden;
            margin-top: 10px;
        }
        
        .progression-fill {
            height: 100%;
            border-radius: 5px;
            transition: width 1s ease;
            background: linear-gradient(90deg, var(--secondary-color), var(--accent-color)) !important;
        }
        
        /* Boutons d'action */
        .btn-primary {
            background: linear-gradient(135deg, var(--secondary-color), #600000) !important;
            border: none !important;
            color: white !important;
        }
        
        .btn-outline-light {
            border-color: var(--border-color) !important;
            color: var(--text-light) !important;
        }
        
        .btn-outline-light:hover {
            background: rgba(255, 255, 255, 0.1) !important;
        }
        
        .section-title {
            color: var(--text-light) !important;
            font-weight: 700;
            margin-bottom: 30px;
            position: relative;
            display: inline-block;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }
        
        .section-title::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 80px;
            height: 3px;
            background: var(--secondary-color);
        }
        
        .alert {
            background: var(--bg-card) !important;
            border: 1px solid var(--border-color) !important;
            color: var(--text-light) !important;
        }
        
        .alert-success {
            border-left: 4px solid #10b981 !important;
        }
        
        .alert-danger {
            border-left: 4px solid #ef4444 !important;
        }
        
        @media (max-width: 768px) {
            body {
                padding-top: 70px;
            }
            
            .formation-card {
                margin-bottom: 15px;
            }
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
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">
                            <i class="fas fa-home me-1"></i>Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/mes-formations">
                            <i class="fas fa-graduation-cap me-1"></i>Mes Formations
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/dashboard">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-12">
                <h1 class="section-title">Mes Formations</h1>
                <p class="text-muted">Consultez toutes vos inscriptions aux formations NOREVIA</p>
            </div>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        @if(isset($message) && $inscriptions->isEmpty())
            <div class="empty-state">
                <i class="fas fa-graduation-cap"></i>
                <h4 class="mb-3">{{ $message }}</h4>
                <p class="text-muted mb-4">Inscrivez-vous à une formation pour commencer votre apprentissage.</p>
                <a href="/#formations" class="btn btn-primary">
                    <i class="fas fa-book me-2"></i>Voir les formations
                </a>
            </div>
        @else
            <div class="row">
                @foreach($inscriptions as $inscription)
                <div class="card formation-card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <!-- En-tête de la formation -->
                                <div class="formation-header mb-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h5 class="formation-title mb-2">
                                                {{ $inscription->formation_titre ?? $inscription->formation_nom ?? 'Formation' }}
                                            </h5>
                                            <div class="d-flex align-items-center flex-wrap gap-2">
                                                @php
                                                    $badgeClass = '';
                                                    $badgeText = '';
                                                    
                                                    switch(strtolower($inscription->statut)) {
                                                        case 'confirmee':
                                                        case 'confirmé':
                                                            $badgeClass = 'badge-primary';
                                                            $badgeText = 'Confirmé';
                                                            break;
                                                        case 'en cours':
                                                            $badgeClass = 'badge-success';
                                                            $badgeText = 'En cours';
                                                            break;
                                                        case 'terminé':
                                                        case 'terminee':
                                                            $badgeClass = 'badge-secondary';
                                                            $badgeText = 'Terminé';
                                                            break;
                                                        default:
                                                            $badgeClass = 'badge-warning';
                                                            $badgeText = 'En attente';
                                                    }
                                                @endphp
                                                
                                                <span class="badge {{ $badgeClass }}">
                                                    {{ $badgeText }}
                                                </span>
                                                
                                                <small class="text-muted d-flex align-items-center">
                                                    <i class="far fa-calendar me-1"></i>
                                                    Inscrit le {{ $inscription->date_inscription_formatted ?? $inscription->created_at->format('d/m/Y') }}
                                                </small>
                                            </div>
                                        </div>
                                        
                                        @if(strtolower($inscription->statut) === 'en attente')
                                        <div>
                                            <form action="{{ route('confirmer-inscription', $inscription->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-check me-1"></i>
                                                    Confirmer
                                                </button>
                                            </form>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Corps de la formation -->
                                <div class="formation-body">
                                    <!-- Informations de date -->
                                    <div class="info-container">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <div class="info-label">Début</div>
                                                <div class="info-value">
                                                    <i class="fas fa-play-circle me-2 text-accent"></i>
                                                    {{ $inscription->date_debut_formatted ?? 'À définir' }}
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <div class="info-label">Fin</div>
                                                <div class="info-value">
                                                    <i class="fas fa-flag-checkered me-2 text-accent"></i>
                                                    {{ $inscription->date_fin_formatted ?? 'À définir' }}
                                                </div>
                                            </div>
                                        </div>
                                        
                                        @if(isset($inscription->montant))
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="info-label">Montant payé</div>
                                                <div class="info-value">
                                                    <i class="fas fa-money-bill-wave me-2 text-accent"></i>
                                                    {{ number_format($inscription->montant, 0, ',', ' ') }} $
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Barre de progression -->
                                    <div class="progression-section">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="progression-label">Progression de la formation</span>
                                            <span class="progression-value">{{ $inscription->progression ?? 0 }}%</span>
                                        </div>
                                        <div class="progression-bar">
                                            <div class="progression-fill" 
                                                 style="width: {{ $inscription->progression ?? 0 }}%;">
                                            </div>
                                        </div>
                                        @if(($inscription->progression ?? 0) >= 100)
                                        <div class="text-center mt-3">
                                            <i class="fas fa-trophy text-accent me-2"></i>
                                            <small class="text-muted">Formation terminée ! Prêt pour la certification.</small>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Actions -->
                            <div class="col-md-4">
                                <div class="formation-actions">
                                    @if(strtolower($inscription->statut) === 'confirmee' || strtolower($inscription->statut) === 'confirmé' || strtolower($inscription->statut) === 'en cours')
                                    <a href="{{ route('formation-details', $inscription->id) }}" class="btn btn-primary btn-lg mb-3 w-100 d-flex align-items-center justify-content-center">
                                        <i class="fas fa-play-circle me-2"></i>
                                        Continuer la formation
                                    </a>
                                    @endif
                                    
                                    <button class="btn btn-outline-light btn-lg mb-3 w-100 d-flex align-items-center justify-content-center" 
                                            onclick="afficherDetails({{ $inscription->id }})">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Plus de détails
                                    </button>
                                    
                                    <button class="btn btn-outline-light btn-lg w-100 d-flex align-items-center justify-content-center" 
                                            onclick="telechargerCertificat({{ $inscription->id }})" 
                                            {{ strtolower($inscription->statut) === 'terminee' || strtolower($inscription->statut) === 'terminé' ? '' : 'disabled' }}>
                                        <i class="fas fa-certificate me-2"></i>
                                        Télécharger certificat
                                    </button>
                                    
                                    @if(strtolower($inscription->statut) === 'en cours')
                                    <div class="text-center mt-3">
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ $inscription->temps_restant ?? '30 jours restants' }}
                                        </small>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            @if($inscriptions->count() > 6)
                <div class="d-flex justify-content-center mt-4">
                    <nav>
                        <ul class="pagination">
                            <li class="page-item disabled">
                                <a class="page-link bg-dark text-light border-secondary" href="#" tabindex="-1">Précédent</a>
                            </li>
                            <li class="page-item active"><a class="page-link bg-secondary border-secondary" href="#">1</a></li>
                            <li class="page-item"><a class="page-link bg-dark text-light border-secondary" href="#">2</a></li>
                            <li class="page-item"><a class="page-link bg-dark text-light border-secondary" href="#">3</a></li>
                            <li class="page-item">
                                <a class="page-link bg-dark text-light border-secondary" href="#">Suivant</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            @endif
        @endif
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Animation de la progression
        document.addEventListener('DOMContentLoaded', function() {
            const progressionBars = document.querySelectorAll('.progression-fill');
            progressionBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0';
                setTimeout(() => {
                    bar.style.width = width;
                }, 100);
            });
            
            // Afficher les détails d'une formation
            window.afficherDetails = function(id) {
                alert('Détails de la formation #' + id + '\nCette fonctionnalité sera bientôt disponible.');
            };
            
            // Télécharger le certificat
            window.telechargerCertificat = function(id) {
                alert('Téléchargement du certificat pour la formation #' + id + '\nCette fonctionnalité sera bientôt disponible.');
            };
        });
    </script>
</body>
</html>