<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - NOREVIA</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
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
            color: var(--text-light);
            font-family: 'Noto Sans JP', sans-serif;
            min-height: 100vh;
        }
        
        .dashboard-container {
            padding-top: 80px;
            padding-left: 280px;
        }
        
        @media (max-width: 991px) {
            .dashboard-container {
                padding-left: 0;
            }
        }
        
        .dashboard-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #000 100%);
            padding: 30px 0;
            border-bottom: 1px solid var(--border-color);
        }
        
        .stat-card {
            background: var(--bg-card);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid var(--border-color);
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--secondary-color), #600000);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 15px;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: var(--accent-color);
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: var(--text-muted);
            font-size: 0.9rem;
        }
        
        .recent-activity {
            background: var(--bg-card);
            border-radius: 8px;
            padding: 20px;
            border: 1px solid var(--border-color);
        }
        
        .activity-item {
            padding: 15px 0;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            background: rgba(139, 0, 0, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: var(--secondary-color);
        }
        
        .course-progress {
            background: var(--bg-card);
            border-radius: 8px;
            padding: 20px;
            border: 1px solid var(--border-color);
        }
        
        .progress-bar-custom {
            height: 8px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--secondary-color), var(--accent-color));
            border-radius: 4px;
        }
    </style>
</head>
<body>

<!-- SIDEBAR (à inclure si non déjà présent) -->
<div id="sidebarMenu" style="position: fixed; left: 0; top: 0; height: 100vh; width: 280px; background: linear-gradient(135deg, var(--primary-color) 0%, #000 100%); border-right: 1px solid var(--border-color); z-index: 1000; padding: 20px;">
    <!-- Votre sidebar ici -->
</div>

<!-- Contenu principal -->
<div class="dashboard-container">
    <!-- Header -->
    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="fw-bold">Tableau de bord</h1>
                    <p class="text-muted mb-0">Bienvenue, {{ Auth::user()->nom_complet ?? Auth::user()->name ?? Auth::user()->email }}</p>
                </div>
                <div class="col-md-6 text-end">
                    <div class="d-inline-flex align-items-center">
                        <div class="me-3">
                            <small class="text-muted">Dernière connexion :</small>
                            <div class="text-light">{{ now()->format('d/m/Y à H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistiques -->
    <div class="container py-5">
        <div class="row">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="stat-value">0</div>
                    <div class="stat-label">Formations actives</div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <div class="stat-value">0</div>
                    <div class="stat-label">Certificats obtenus</div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-value">0h</div>
                    <div class="stat-label">Temps d'apprentissage</div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="stat-value">0%</div>
                    <div class="stat-label">Progression globale</div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-lg-8">
                <div class="course-progress mb-4">
                    <h4 class="fw-bold mb-4">Progression des formations</h4>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Vous n'avez pas encore de formations actives. 
                        <a href="#formations" class="alert-link">Parcourir les formations</a>
                    </div>
                    
                    <!-- Exemple de progression (à remplacer par des données réelles) -->
                    <div class="d-none">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                               