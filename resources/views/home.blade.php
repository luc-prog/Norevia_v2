<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NOREVIA - Technologie et Science</title>
    
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!-- CSRF Token pour Laravel -->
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
            line-height: 1.6;
        }
        
        /* Navigation avec style japonais */
        .navbar {
            background: linear-gradient(135deg, rgba(26,26,26,0.95) 0%, rgba(0,0,0,0.9) 100%) !important;
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--border-color);
            padding: 15px 0;
            transition: all 0.3s ease;
        }

         /* Modal d'authentification */
    .auth-modal {
        background: linear-gradient(135deg, var(--bg-card) 0%, var(--primary-color) 100%);
    }
    
    .auth-tabs {
        border-bottom: 1px solid var(--border-color);
        margin-bottom: 1.5rem;
    }
    
    .auth-tabs .nav-link {
        color: var(--text-muted) !important;
        border: none;
        border-bottom: 3px solid transparent;
        padding: 10px 20px;
        font-weight: 500;
        margin: 0;
        background: transparent;
    }
    
    .auth-tabs .nav-link.active {
        color: var(--accent-color) !important;
        border-bottom-color: var(--accent-color);
        background: transparent;
    }
    
    .auth-form-section {
        display: none;
        animation: fadeIn 0.5s ease;
    }
    
    .auth-form-section.active {
        display: block;
    }
    
    .social-login {
        text-align: center;
        margin: 20px 0;
    }
    
    .social-login .btn {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0 5px;
        font-size: 1.2rem;
    }
    
    .divider {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 20px 0;
        color: var(--text-muted);
    }
    
    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid var(--border-color);
    }
    
    .divider span {
        padding: 0 15px;
    }
    
    /* Form steps */
    .form-step {
        display: none;
        animation: slideInRight 0.5s ease;
    }
    
    .form-step.active {
        display: block;
    }
    
    /* Verification code input */
    .verification-code {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin: 20px 0;
    }
    
    .verification-code input {
        width: 50px;
        height: 60px;
        text-align: center;
        font-size: 1.5rem;
        font-weight: bold;
        border: 2px solid var(--border-color);
        border-radius: 4px;
        background: rgba(255,255,255,0.05);
        color: var(--text-light);
    }
    
    .verification-code input:focus {
        border-color: var(--accent-color);
        box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        outline: none;
    }
    
    /* Password strength indicator */
    .password-strength {
        height: 4px;
        background: var(--border-color);
        margin-top: 5px;
        border-radius: 2px;
        overflow: hidden;
    }
    
    .password-strength-bar {
        height: 100%;
        width: 0%;
        transition: width 0.3s ease, background-color 0.3s ease;
    }
    
    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes slideInRight {
        from { 
            opacity: 0;
            transform: translateX(20px);
        }
        to { 
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    /* Loading states */
    .btn-loading {
        position: relative;
        color: transparent !important;
    }
    
    .btn-loading::after {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        top: 50%;
        left: 50%;
        margin-left: -10px;
        margin-top: -10px;
        border: 2px solid rgba(255,255,255,0.3);
        border-top: 2px solid white;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    /* Success/Error messages */
    .alert-auth {
        border-radius: 4px;
        padding: 12px 15px;
        margin-bottom: 20px;
        border-left: 4px solid;
    }
    
    .alert-success {
        background: rgba(40, 167, 69, 0.1);
        border-left-color: #28a745;
        color: #d4edda;
    }
    
    .alert-error {
        background: rgba(220, 53, 69, 0.1);
        border-left-color: #dc3545;
        color: #f8d7da;
    }
    
    .alert-info {
        background: rgba(23, 162, 184, 0.1);
        border-left-color: #17a2b8;
        color: #d1ecf1;
    }
    
    /* Resend code link */
    .resend-link {
        cursor: pointer;
        text-decoration: none;
        color: var(--accent-color);
        font-weight: 500;
    }
    
    .resend-link:hover {
        text-decoration: underline;
    }
    
    .resend-link.disabled {
        color: var(--text-muted);
        cursor: not-allowed;
        text-decoration: none;
    }

        
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            letter-spacing: 1px;
            color: var(--text-light) !important;
            position: relative;
        }
        
        .navbar-brand::after {
            content: "";
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--secondary-color);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .navbar-brand:hover::after {
            transform: scaleX(1);
        }
        
        .nav-link {
            color: var(--text-light) !important;
            font-weight: 500;
            margin: 0 8px;
            padding: 8px 16px !important;
            border-radius: 4px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .nav-link::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(139, 0, 0, 0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .nav-link:hover::before {
            left: 100%;
        }
        
        .nav-link:hover, .nav-link.active {
            background-color: rgba(139, 0, 0, 0.1);
            color: var(--accent-color) !important;
        }
        
        .navbar-toggler {
            border: 1px solid var(--border-color);
            padding: 4px 8px;
        }
        
        .navbar-toggler:focus {
            box-shadow: 0 0 0 2px rgba(139, 0, 0, 0.25);
        }
        
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* Boutons de navigation */
        .nav-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        /* Hero Section avec style japonais */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, #000 100%);
            color: var(--text-light);
            padding: 160px 0 100px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-slide {
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
            display: flex;
            align-items: center;
        }

        .hero-slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, 
                rgba(26, 26, 26, 0.85) 0%, 
                rgba(0, 0, 0, 0.8) 50%,
                rgba(26, 26, 26, 0.7) 100%);
            z-index: 1;
        }

        .hero-slide .container {
            position: relative;
            z-index: 2;
        }
        
        .hero-section h1 {
            font-weight: 700;
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            position: relative;
            display: inline-block;
        }
        
        .hero-section h1::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100px;
            height: 4px;
            background: var(--secondary-color);
        }
        
        .hero-section p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            max-width: 600px;
        }
        
        /* Boutons avec style japonais */
        .btn-primary {
            background: linear-gradient(135deg, var(--secondary-color), #600000);
            border: none;
            padding: 12px 30px;
            border-radius: 2px;
            font-weight: 600;
            color: var(--text-light);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(139, 0, 0, 0.3);
        }
        
        .btn-primary::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .btn-primary:hover::before {
            left: 100%;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(139, 0, 0, 0.4);
        }
        
        .btn-outline-primary {
            border: 2px solid var(--secondary-color);
            color: var(--secondary-color);
            border-radius: 2px;
            padding: 10px 25px;
            font-weight: 600;
            background: transparent;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background: var(--secondary-color);
            color: var(--text-light);
            transform: translateY(-3px);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--accent-color), #b8941f);
            border: none;
            padding: 12px 30px;
            border-radius: 2px;
            font-weight: 600;
            color: var(--primary-color);
        }

        .btn-register {
            background: linear-gradient(135deg, var(--accent-color), #b8941f);
            border: none;
            padding: 10px 25px;
            border-radius: 2px;
            font-weight: 600;
            color: var(--primary-color);
            transition: all 0.3s ease;
        }
        
        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(212, 175, 55, 0.4);
        }
        
        /* Cartes avec style japonais */
        .service-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            border-radius: 4px;
            overflow: hidden;
            background-color: var(--bg-card);
            color: var(--text-light);
            position: relative;
            height: 100%;
        }
        
        .service-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--secondary-color);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }
        
        .service-card:hover::before {
            transform: scaleY(1);
        }
        
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.4);
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .price-tag {
            background: var(--secondary-color);
            color: var(--text-light);
            padding: 8px 15px;
            border-radius: 2px;
            font-weight: bold;
            display: inline-block;
        }
        
        .duration-badge {
            background: var(--accent-color);
            color: var(--primary-color);
            padding: 5px 12px;
            border-radius: 2px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        /* Sections */
        .section-title {
            color: var(--text-light);
            font-weight: 700;
            margin-bottom: 3rem;
            position: relative;
            display: inline-block;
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
        
        .section-title.text-center::after {
            left: 50%;
            transform: translateX(-50%);
        }
        
        /* Feature Icons */
        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--secondary-color), #600000);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 4px 10px rgba(139, 0, 0, 0.3);
        }
        
        .feature-icon i {
            font-size: 2rem;
            color: var(--text-light);
        }
        
        /* Footer */
        .footer {
            background: var(--primary-color);
            color: var(--text-light);
            padding: 60px 0 20px;
            border-top: 1px solid var(--border-color);
        }
        
        .footer h5 {
            color: var(--accent-color);
            margin-bottom: 1.5rem;
            font-weight: 600;
        }
        
        .footer a {
            color: var(--text-light);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer a:hover {
            color: var(--accent-color);
        }
        
        /* Modal Styles */
        .modal-content {
            background-color: var(--bg-card);
            color: var(--text-light);
            border-radius: 4px;
            border: 1px solid var(--border-color);
        }
        
        .modal-header {
            background: linear-gradient(135deg, var(--primary-color), #000);
            color: var(--text-light);
            border-bottom: 1px solid var(--border-color);
        }
        
        .modal-footer {
            border-top: 1px solid var(--border-color);
        }
        
        .form-control, .form-select {
            background-color: rgba(255,255,255,0.05);
            border: 1px solid var(--border-color);
            color: var(--text-light);
            border-radius: 2px;
        }
        
        .form-control:focus, .form-select:focus {
            background-color: rgba(255,255,255,0.1);
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(139, 0, 0, 0.25);
            color: var(--text-light);
        }
        
        .form-label {
            color: var(--text-light);
            font-weight: 500;
        }
        
        /* Carousel styles */
        .carousel-indicators {
            bottom: 30px;
        }

        .carousel-indicators button {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin: 0 8px;
            background-color: rgba(255, 255, 255, 0.5);
            border: 2px solid transparent;
        }

        .carousel-indicators button.active {
            background-color: var(--secondary-color);
            border-color: white;
        }

        .carousel-control-prev,
        .carousel-control-next {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            margin: 0 20px;
            backdrop-filter: blur(10px);
        }

        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        /* Animation pour le texte */
        .carousel-item h1,
        .carousel-item p,
        .carousel-item .btn {
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Loading spinner */
        .loading-spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top: 2px solid var(--secondary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-right: 10px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Page d'enregistrement */
        .register-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, #000 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 120px 0 80px;
        }
        
        .register-card {
            background: var(--bg-card);
            border-radius: 4px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.4);
            border: 1px solid var(--border-color);
        }
        
        .register-header {
            background: linear-gradient(135deg, var(--primary-color), #000);
            padding: 2rem;
            border-bottom: 1px solid var(--border-color);
            text-align: center;
        }
        
        .register-body {
            padding: 2rem;
        }
        
        .form-check-input:checked {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .carousel-item {
                height: 80vh;
                min-height: 500px;
            }
            
            .hero-slide .container {
                text-align: center;
            }
            
            .carousel-control-prev,
            .carousel-control-next {
                width: 40px;
                height: 40px;
                margin: 0 10px;
            }

            .hero-section {
                padding: 140px 0 80px;
            }
            
            .hero-section h1 {
                font-size: 2.5rem;
            }
            
            .navbar-collapse {
                background: rgba(26,26,26,0.95);
                padding: 15px;
                border-radius: 4px;
                margin-top: 10px;
                border: 1px solid var(--border-color);
            }
            
            .nav-buttons {
                flex-direction: column;
                width: 100%;
                margin-top: 10px;
            }
            
            .nav-buttons .btn {
                width: 100%;
                margin: 5px 0;
            }
        }

        .service-action-btn {
            margin-top: 15px;
            width: 100%;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: var(--secondary-color);
        }

        .contact-section {
            background: linear-gradient(135deg, var(--bg-card) 0%, var(--primary-color) 100%);
        }
        /* ========== SIDEBAR MENU POUR UTILISATEUR CONNECTÉ ========== */
#sidebarMenu {
    position: fixed;
    left: 0;
    top: 0;
    height: 100vh;
    width: 280px;
    background: linear-gradient(135deg, var(--primary-color) 0%, #000 100%);
    border-right: 1px solid var(--border-color);
    z-index: 1000;
    transform: translateX(-100%);
    transition: transform 0.3s ease;
    overflow-y: auto;
}

#sidebarMenu.active {
    transform: translateX(0);
}

.sidebar-header {
    padding: 20px;
    border-bottom: 1px solid var(--border-color);
    background: rgba(26, 26, 26, 0.9);
}

.sidebar-user {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    border-bottom: 1px solid var(--border-color);
}

.user-avatar-sidebar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--secondary-color), #600000);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.user-info-sidebar h6 {
    margin: 0;
    font-weight: 600;
    color: var(--text-light);
}

.user-info-sidebar small {
    color: var(--text-muted);
    font-size: 0.85rem;
}

.sidebar-nav {
    padding: 20px 0;
}

.sidebar-nav .nav-item {
    margin: 0;
}

.sidebar-nav .nav-link {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    color: var(--text-muted);
    text-decoration: none;
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
}

.sidebar-nav .nav-link:hover,
.sidebar-nav .nav-link.active {
    background: rgba(139, 0, 0, 0.1);
    color: var(--text-light);
    border-left-color: var(--secondary-color);
}

.sidebar-nav .nav-link i {
    width: 24px;
    margin-right: 12px;
    text-align: center;
}

.sidebar-nav .nav-link.active {
    background: rgba(139, 0, 0, 0.15);
    color: var(--accent-color);
}

.sidebar-badge {
    margin-left: auto;
    background: var(--secondary-color);
    color: white;
    font-size: 0.75rem;
    padding: 2px 8px;
    border-radius: 10px;
}

.sidebar-footer {
    padding: 20px;
    border-top: 1px solid var(--border-color);
    position: absolute;
    bottom: 0;
    width: 100%;
    background: var(--primary-color);
}

.sidebar-toggle-btn {
    position: fixed;
    top: 20px;
    left: 20px;
    z-index: 1001;
    background: var(--secondary-color);
    border: none;
    width: 45px;
    height: 45px;
    border-radius: 8px;
    color: white;
    font-size: 1.2rem;
    display: none;
    align-items: center;
    justify-content: center;
}

/* Overlay pour mobile */
.sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 999;
    display: none;
}

.sidebar-overlay.active {
    display: block;
}

/* Ajustement du contenu principal quand sidebar ouverte */
body.sidebar-open {
    overflow: hidden;
}

body.sidebar-open .main-content {
    transform: translateX(280px);
}

/* Pour desktop, sidebar visible par défaut */
@media (min-width: 992px) {
    #sidebarMenu {
        transform: translateX(0);
    }
    
    .sidebar-toggle-btn {
        display: none;
    }
    
    body {
        padding-left: 280px;
    }
    
    .navbar {
        padding-left: 280px;
    }
}

/* Pour mobile */
@media (max-width: 991px) {
    .sidebar-toggle-btn {
        display: flex;
    }
    
    body {
        padding-left: 0;
    }
    
    .navbar {
        padding-left: 0;
    }
}

/* Custom scrollbar pour sidebar */
#sidebarMenu::-webkit-scrollbar {
    width: 6px;
}

#sidebarMenu::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
}

#sidebarMenu::-webkit-scrollbar-thumb {
    background: var(--border-color);
    border-radius: 3px;
}
    </style>
</head>
<body>

<!-- Sidebar Menu pour utilisateur connecté -->
<div id="sidebarMenu" class="d-none">
    <div class="sidebar-header">
        <a href="/" class="d-flex align-items-center text-decoration-none">
            <img src="/images/logo_norevia.png" alt="NOREVIA" style="height: 40px;" class="me-2">
            <span class="fw-bold text-light">NOREVIA</span>
        </a>
    </div>
    
    <div class="sidebar-user">
        <div class="user-avatar-sidebar" id="sidebarUserAvatar">
            <i class="fas fa-user"></i>
        </div>
        <div class="user-info-sidebar">
            <h6 id="sidebarUserName">Ramz Bula</h6>
            <small id="sidebarUserEmail">0902bulanabi@gmail.com</small>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <div class="nav-item">
            <a href="/dashboard" class="nav-link active">
                <i class="fas fa-tachometer-alt"></i>
                <span>Tableau de bord</span>
            </a>
        </div>
        
        
      <div class="nav-item">
<a class="dropdown-item" href="/mes-formations">
                                    <i class="fas fa-graduation-cap me-2"></i>Mes formations
                                </a>
        </div>
        
        <div class="nav-item">
            <a href="/mes-certificats" class="nav-link">
                <i class="fas fa-certificate"></i>
                <span>Mes certificats</span>
            </a>
        </div>
        
        
        <div class="nav-item">
            <a href="/mes-projets" class="nav-link">
                <i class="fas fa-project-diagram"></i>
                <span>Mes projets</span>
            </a>
        </div>
        
        <div class="nav-item">
            <a href="/parametres" class="nav-link">
                <i class="fas fa-cog"></i>
                <span>Paramètres</span>
            </a>
        </div>
        
    </nav>
    
    <div class="sidebar-footer">
        <button class="btn btn-danger w-100" onclick="logout()">
            <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
        </button>
    </div>
</div>

<!-- Bouton pour ouvrir/fermer le sidebar (mobile) -->
<button class="sidebar-toggle-btn" id="sidebarToggle">
    <i class="fas fa-bars"></i>
</button>

<!-- Overlay pour mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            <img src="/images/logo_norevia.png" alt="NOREVIA" class="me-2" style="height: 55px;">NOREVIA
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active fw-semibold" href="#accueil">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold" href="#services">Nos services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold" href="#formations">Formations</a>
                </li>
                <!-- Menu supplémentaire pour utilisateur connecté -->
                <div id="userMenu" class="d-none">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="/dashboard">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                </div>
            </ul>
            <div class="nav-buttons">
                <!-- Afficher ces boutons si NON connecté -->
                <div id="guestButtons">
                    <a class="btn btn-primary" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">
                        <i class="fas fa-sign-in-alt me-2"></i>Se Connecter
                    </a>
                    <a class="btn btn-success" href="#contact">
                        <i class="fas fa-comments me-2"></i>Nous contacter
                    </a>
                </div>
                
                <!-- Afficher ce menu si connecté -->
                <div id="userButtons" class="d-none">
                    <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle d-flex align-items-center" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="me-2">
                                <i class="fas fa-user-circle fa-lg"></i>
                            </div>
                            <div class="text-start">
                                <span id="userName" class="fw-semibold"></span>
                                <small id="userStatus" class="d-block text-light opacity-75">En ligne</small>
                            </div>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item" href="/dashboard">
                                    <i class="fas fa-tachometer-alt me-2"></i>Tableau de bord
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="/mes-cours">
                                    <i class="fas fa-book me-2"></i>Mes cours
                                    <span class="badge bg-primary rounded-pill float-end" id="courseCount">0</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="/mes-formations">
                                    <i class="fas fa-graduation-cap me-2"></i>Mes formations
                                    <span class="badge bg-success rounded-pill float-end" id="formationCount">0</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="/mes-certificats">
                                    <i class="fas fa-certificate me-2"></i>Mes certificats
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="/mes-commandes">
                                    <i class="fas fa-shopping-cart me-2"></i>Mes commandes
                                    <span class="badge bg-warning rounded-pill float-end" id="orderCount">0</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="/activites">
                                    <i class="fas fa-history me-2"></i>Mes activités
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="/mon-profil">
                                    <i class="fas fa-user-cog me-2"></i>Mon profil
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="/parametres">
                                    <i class="fas fa-cog me-2"></i>Paramètres
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="#" onclick="logout()">
                                    <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

    <!-- Modal Principal d'Authentification -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content auth-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="loginModalLabel">
                    <i class="fas fa-user-circle me-2"></i>Bienvenue sur NOREVIA
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="container-fluid">
                    <div class="row">
                        <!-- Section d'illustration -->
                        <div class="col-md-6 d-none d-md-block p-5" style="background: linear-gradient(135deg, rgba(139,0,0,0.1) 0%, rgba(0,0,0,0.2) 100%);">
                            <div class="text-center mt-5">
                                <i class="fas fa-graduation-cap display-1 text-accent mb-4"></i>
                                <h4 class="fw-bold mb-3">Votre succès commence ici</h4>
                                <p class="text-muted">Rejoignez notre communauté de plus de 1500 apprenants et développez vos compétences professionnelles.</p>
                                
                                <div class="mt-5">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fas fa-check-circle text-success me-3"></i>
                                        <span>Formations certifiantes</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fas fa-check-circle text-success me-3"></i>
                                        <span>Accompagnement personnalisé</span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-check-circle text-success me-3"></i>
                                        <span>Support 24/7</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Section des formulaires -->
                        <div class="col-md-6 p-5">
                            <!-- Tabs pour Connexion/Inscription -->
                            <ul class="nav nav-tabs auth-tabs" id="authTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login-form" type="button">
                                        <i class="fas fa-sign-in-alt me-2"></i>Connexion
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register-form" type="button">
                                        <i class="fas fa-user-plus me-2"></i>Inscription
                                    </button>
                                </li>
                            </ul>
                            
                            <div class="tab-content mt-4">
                                <!-- Formulaire de Connexion -->
                                <div class="tab-pane fade show active" id="login-form" role="tabpanel">
                                    <div id="loginAlert"></div>
                                    <form id="loginForm">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Adresse Email *</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                <input type="email" class="form-control" name="email" placeholder="votre@email.com" required>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Mot de passe *</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                <input type="password" class="form-control" name="password" id="loginPassword" required>
                                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('loginPassword')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mt-2">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                                    <label class="form-check-label small" for="remember">Se souvenir de moi</label>
                                                </div>
                                                <a href="#" class="small text-accent" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal" data-bs-dismiss="modal">
                                                    Mot de passe oublié ?
                                                </a>
                                            </div>
                                        </div>
                                        
                                        <div class="d-grid mb-3">
                                            <button type="submit" class="btn btn-primary btn-lg">
                                                <i class="fas fa-sign-in-alt me-2"></i>Se Connecter
                                            </button>
                                        </div>
                                        
                                        <div class="divider">
                                            <span>Ou continuer avec</span>
                                        </div>
                                        
                                        <div class="social-login">
                                            <button type="button" class="btn btn-outline-primary">
                                                <i class="fab fa-google"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-primary">
                                                <i class="fab fa-facebook-f"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-primary">
                                                <i class="fab fa-twitter"></i>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                
                                <!-- Formulaire d'Inscription -->
                                <div class="tab-pane fade" id="register-form" role="tabpanel">
                                    <div id="registerAlert"></div>
                                    <form id="registerForm">
                                        @csrf
                                        <div class="form-step active" id="step1">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Nom complet *</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                    <input type="text" class="form-control" name="nom_complet" placeholder="John Doe" required>
                                                </div>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Adresse Email *</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                    <input type="email" class="form-control" name="email" placeholder="votre@email.com" required>
                                                    <button class="btn btn-outline-secondary" type="button" onclick="checkEmailAvailability()">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </div>
                                                <small id="emailCheck" class="d-none"></small>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">Mot de passe *</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                        <input type="password" class="form-control" name="password" id="regPassword" required onkeyup="checkPasswordStrength(this.value)">
                                                    </div>
                                                    <div class="password-strength mt-2">
                                                        <div class="password-strength-bar" id="passwordStrengthBar"></div>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">Confirmer *</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                        <input type="password" class="form-control" name="password_confirmation" id="regPasswordConfirm" required>
                                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('regPasswordConfirm')">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    </div>
                                                    <small id="passwordMatch" class="d-none"></small>
                                                </div>
                                            </div>
                                            
                                            <div class="form-check mb-4">
                                                <input class="form-check-input" type="checkbox" name="accept_terms" id="acceptTerms" required>
                                                <label class="form-check-label small" for="acceptTerms">
                                                    J'accepte les <a href="#" class="text-accent">conditions d'utilisation</a> et la <a href="#" class="text-accent">politique de confidentialité</a> *
                                                </label>
                                            </div>
                                            
                                            <div class="d-grid">
                                                <button type="button" class="btn btn-primary" onclick="nextStep(2)">
                                                    Continuer <i class="fas fa-arrow-right ms-2"></i>
                                                </button>
                                            </div>
                                            
                                            <div class="text-center mt-3">
                                                <small class="text-muted">
                                                    Vous avez déjà un compte ? 
                                                    <a href="#" class="text-accent" onclick="switchToLogin()">Connectez-vous</a>
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <!-- Étape 2 : Informations supplémentaires -->
                                        <div class="form-step" id="step2">
                                            <h6 class="mb-4"><i class="fas fa-info-circle me-2"></i>Informations supplémentaires</h6>
                                            
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Téléphone</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                                        <input type="tel" class="form-control" name="telephone" placeholder="+243 000 000 000">
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Pays</label>
                                                    <select class="form-select" name="pays">
                                                        <option value="">Sélectionner</option>
                                                        <option value="cd">RDC</option>
                                                        <option value="fr">France</option>
                                                        <option value="be">Belgique</option>
                                                        <option value="ch">Suisse</option>
                                                        <option value="ca">Canada</option>
                                                    </select>
                                                </div>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label">Profession</label>
                                                <input type="text" class="form-control" name="profession" placeholder="Votre profession">
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label">Intérêts de formation</label>
                                                <select class="form-select" name="interet" multiple>
                                                    <option value="dev">Développement Web</option>
                                                    <option value="marketing">Marketing Digital</option>
                                                    <option value="design">Design Graphique</option>
                                                    <option value="ia">Intelligence Artificielle</option>
                                                    <option value="langues">Langues</option>
                                                </select>
                                            </div>
                                            
                                            <div class="d-flex justify-content-between mt-4">
                                                <button type="button" class="btn btn-outline-secondary" onclick="prevStep(1)">
                                                    <i class="fas fa-arrow-left me-2"></i>Retour
                                                </button>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-user-plus me-2"></i>S'inscrire
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Mot de Passe Oublié -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content auth-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="forgotPasswordModalLabel">
                    <i class="fas fa-key me-2"></i>Réinitialisation du mot de passe
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="auth-form-section active" id="forgotPasswordStep1">
                    <div class="text-center mb-4">
                        <i class="fas fa-lock fa-3x text-accent mb-3"></i>
                        <p class="text-muted">Entrez votre adresse email pour recevoir un code de réinitialisation</p>
                    </div>
                    
                    <form id="forgotPasswordForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Adresse Email *</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control" name="email" placeholder="votre@email.com" required>
                            </div>
                        </div>
                        
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>Envoyer le code
                            </button>
                        </div>
                    </form>
                    
                    <div class="text-center">
                        <a href="#" class="text-accent" data-bs-toggle="modal" data-bs-target="#loginModal" data-bs-dismiss="modal">
                            <i class="fas fa-arrow-left me-1"></i>Retour à la connexion
                        </a>
                    </div>
                </div>
                
                <div class="auth-form-section" id="forgotPasswordStep2">
                    <div class="text-center mb-4">
                        <i class="fas fa-mail-bulk fa-3x text-accent mb-3"></i>
                        <p class="text-muted">Entrez le code de vérification envoyé à votre email</p>
                    </div>
                    
                    <form id="verifyCodeForm">
                        @csrf
                        <input type="hidden" name="email" id="verificationEmail">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Code de vérification *</label>
                            <div class="verification-code">
                                <input type="text" maxlength="1" data-index="1">
                                <input type="text" maxlength="1" data-index="2">
                                <input type="text" maxlength="1" data-index="3">
                                <input type="text" maxlength="1" data-index="4">
                                <input type="text" maxlength="1" data-index="5">
                                <input type="text" maxlength="1" data-index="6">
                            </div>
                            <input type="hidden" name="verification_code" id="verificationCode">
                        </div>
                        
                        <div class="text-center mb-3">
                            <small class="text-muted">
                                Vous n'avez pas reçu le code ? 
                                <a href="#" class="resend-link" id="resendCodeLink" onclick="resendVerificationCode()">
                                    Renvoyer
                                </a>
                                <span id="countdown" class="d-none">(60s)</span>
                            </small>
                        </div>
                        
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check-circle me-2"></i>Vérifier le code
                            </button>
                        </div>
                    </form>
                </div>
                
                <div class="auth-form-section" id="forgotPasswordStep3">
                    <div class="text-center mb-4">
                        <i class="fas fa-lock-open fa-3x text-success mb-3"></i>
                        <p class="text-muted">Créez votre nouveau mot de passe</p>
                    </div>
                    
                    <form id="resetPasswordForm">
                        @csrf
                        <input type="hidden" name="email" id="resetEmail">
                        <input type="hidden" name="token" id="resetToken">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nouveau mot de passe *</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" name="password" id="newPassword" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('newPassword')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="password-strength mt-2">
                                <div class="password-strength-bar" id="newPasswordStrengthBar"></div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Confirmer le mot de passe *</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" name="password_confirmation" id="newPasswordConfirm" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('newPasswordConfirm')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small id="newPasswordMatch" class="d-none"></small>
                        </div>
                        
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check me-2"></i>Réinitialiser le mot de passe
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>



    <!-- Section Hero avec Carousel -->
    <section id="accueil" class="hero-section">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
            <!-- Indicateurs -->
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
            </div>
            
            <!-- Slides -->
            <div class="carousel-inner">
                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');">
                        <div class="container">
                            <div class="row align-items-center min-vh-100">
                                <div class="col-lg-6">
                                    <h1 class="display-4 fw-bold mb-4">Formations professionnelles</h1>
                                    <p class="lead mb-4 fs-5">Développez vos compétences avec nos formations adaptées aux besoins du marché moderne</p>
                                    <div class="d-flex flex-wrap gap-3">
                                        <a href="#formations" class="btn btn-light btn-lg">
                                            <i class="fas fa-play-circle me-2"></i>Découvrir tous nos services
                                        </a>
                                        <a href="#presentation" class="btn btn-outline-light btn-lg">
                                            <i class="fas fa-info-circle me-2"></i>Voir la présentation
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 2 -->
                <div class="carousel-item">
                    <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1535223289827-42f1e9919769?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');">
                        <div class="container">
                            <div class="row align-items-center min-vh-100">
                                <div class="col-lg-6">
                                    <h1 class="display-4 fw-bold mb-4">Développement Web & Mobile</h1>
                                    <p class="lead mb-4 fs-5">Devenez développeur fullstack avec nos formations intensives en programmation</p>
                                    <div class="d-flex flex-wrap gap-3">
                                        <a href="/inscription?formation=2" class="btn btn-light btn-lg">
                                            <i class="fas fa-code me-2"></i>Apprendre la programmation
                                        </a>
                                        <a href="#formations" class="btn btn-outline-light btn-lg">
                                            <i class="fas fa-list me-2"></i>Voir le programme
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 3 -->
                <div class="carousel-item">
                    <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');">
                        <div class="container">
                            <div class="row align-items-center min-vh-100">
                                <div class="col-lg-6">
                                    <h1 class="display-4 fw-bold mb-4">Marketing Digital</h1>
                                    <p class="lead mb-4 fs-5">Maîtrisez les stratégies digitales pour booster votre entreprise en ligne</p>
                                    <div class="d-flex flex-wrap gap-3">
                                        <a href="/inscription?formation=3" class="btn btn-light btn-lg">
                                            <i class="fas fa-chart-line me-2"></i>Démarrer en marketing
                                        </a>
                                        <a href="#services" class="btn btn-outline-light btn-lg">
                                            <i class="fas fa-rocket me-2"></i>Nos services
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 4 -->
                <div class="carousel-item">
                    <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1553877522-43269d4ea984?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');">
                        <div class="container">
                            <div class="row align-items-center min-vh-100">
                                <div class="col-lg-6">
                                    <h1 class="display-4 fw-bold mb-4">Intelligence Artificielle</h1>
                                    <p class="lead mb-4 fs-5">Formez-vous aux technologies d'IA et transformez votre carrière</p>
                                    <div class="d-flex flex-wrap gap-3">
                                        <a href="/inscription?formation=5" class="btn btn-light btn-lg">
                                            <i class="fas fa-robot me-2"></i>Découvrir l'IA
                                        </a>
                                        <a href="#contact" class="btn btn-outline-light btn-lg">
                                            <i class="fas fa-graduation-cap me-2"></i>Nous rejoindre
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contrôles -->
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Précédent</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Suivant</span>
            </button>
        </div>
    </section>

    <!-- Modal d'enregistrement -->
    <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="registerModalLabel">
                        <i class="fas fa-user-plus me-2"></i>Créer un compte
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="registerForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nom *</label>
                                <input type="text" class="form-control" name="nom" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Prénom *</label>
                                <input type="text" class="form-control" name="prenom" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Mot de passe *</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Confirmer le mot de passe *</label>
                                <input type="password" class="form-control" name="password_confirmation" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Téléphone</label>
                                <input type="tel" class="form-control" name="telephone">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Date de naissance</label>
                                <input type="date" class="form-control" name="date_naissance">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Adresse</label>
                            <input type="text" class="form-control" name="adresse" placeholder="Votre adresse complète">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Ville</label>
                                <input type="text" class="form-control" name="ville">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Code postal</label>
                                <input type="text" class="form-control" name="code_postal">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pays</label>
                            <select class="form-select" name="pays">
                                <option value="">Sélectionnez votre pays</option>
                                <option value="france">France</option>
                                <option value="rdc">République Démocratique du Congo</option>
                                <option value="belgique">Belgique</option>
                                <option value="suisse">Suisse</option>
                                <option value="canada">Canada</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Profession</label>
                            <input type="text" class="form-control" name="profession" placeholder="Votre profession actuelle">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Formations d'intérêt</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="interets[]" value="developpement" id="dev">
                                <label class="form-check-label" for="dev">Développement Web & Mobile</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="interets[]" value="marketing" id="marketing">
                                <label class="form-check-label" for="marketing">Marketing Digital</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="interets[]" value="design" id="design">
                                <label class="form-check-label" for="design">Design Graphique</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="interets[]" value="ia" id="ia">
                                <label class="form-check-label" for="ia">Intelligence Artificielle</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="interets[]" value="langues" id="langues">
                                <label class="form-check-label" for="langues">Langues</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Niveau d'études</label>
                            <select class="form-select" name="niveau_etudes">
                                <option value="">Sélectionnez votre niveau</option>
                                <option value="secondaire">Secondaire</option>
                                <option value="bac">Baccalauréat</option>
                                <option value="licence">Licence</option>
                                <option value="master">Master</option>
                                <option value="doctorat">Doctorat</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Comment nous avez-vous connu ?</label>
                            <select class="form-select" name="source">
                                <option value="">Sélectionnez une option</option>
                                <option value="recherche">Recherche en ligne</option>
                                <option value="reseau">Réseaux sociaux</option>
                                <option value="recommandation">Recommandation</option>
                                <option value="publicite">Publicité</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="newsletter" id="newsletter">
                            <label class="form-check-label" for="newsletter">
                                Je souhaite recevoir la newsletter et les offres promotionnelles
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="accept_conditions" required>
                            <label class="form-check-label">
                                J'accepte les <a href="#" class="text-accent">conditions d'utilisation</a> et la <a href="#" class="text-accent">politique de confidentialité</a> *
                            </label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" onclick="soumettreInscription()">
                        <div class="loading-spinner" id="spinner-register"></div>
                        <i class="fas fa-user-plus me-2"></i>Créer mon compte
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Le reste du code (sections formations, services, etc.) reste inchangé -->
    <!-- Section Formations -->
     <!-- Section Formations -->
    <section id="formations" class="py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col text-center">
                    <h2 class="section-title">Nos Formations</h2>
                    <p class="lead text-muted">Découvrez notre gamme complète de formations professionnelles conçues pour vous préparer aux défis de demain</p>
                </div>
            </div>
            <div class="row g-4">
                <!-- Formation 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card service-card h-100">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold">Initiation à l'informatique</h5>
                            <p class="card-text text-muted">Maîtrisez les bases essentielles de l'informatique moderne et découvrez les outils numériques indispensables.</p>
                            <p class="text-primary fw-semibold">Fondamental pour tous les secteurs professionnels</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="duration-badge">2 semaines</span>
                                <span class="price-tag">20$</span>
                            </div>
                            <a href="/inscription?formation=1" class="btn btn-primary w-100">S'inscrire</a>
                        </div>
                    </div>
                </div>
                
                <!-- Formation 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card service-card h-100">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold">Programmation Web & Mobile</h5>
                            <p class="card-text text-muted">Apprenez HTML, CSS, JavaScript, Python, SQL et React Native pour créer des applications complètes.</p>
                            <p class="text-primary fw-semibold">Compétences très demandées sur le marché</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="duration-badge">4 semaines</span>
                                <span class="price-tag">30$</span>
                            </div>
                            <a href="/inscription?formation=2" class="btn btn-primary w-100">S'inscrire</a>
                        </div>
                    </div>
                </div>
                
                <!-- Formation 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card service-card h-100">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold">Marketing Digital & E-commerce</h5>
                            <p class="card-text text-muted">Développez votre présence en ligne et maîtrisez les stratégies de vente digitale.</p>
                            <p class="text-primary fw-semibold">Essentiel pour la croissance des entreprises</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="duration-badge">3 semaines</span>
                                <span class="price-tag">15$</span>
                            </div>
                            <a href="/inscription?formation=3" class="btn btn-primary w-100">S'inscrire</a>
                        </div>
                    </div>
                </div>
                
                <!-- Formation 4 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card service-card h-100">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold">Graphisme (Canva & Photoshop)</h5>
                            <p class="card-text text-muted">Créez des visuels professionnels et développez votre créativité avec les outils de design.</p>
                            <p class="text-primary fw-semibold">Indispensable pour la communication visuelle</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="duration-badge">4 semaines</span>
                                <span class="price-tag">20$</span>
                            </div>
                            <a href="/inscription?formation=4" class="btn btn-primary w-100">S'inscrire</a>
                        </div>
                    </div>
                </div>
                
                <!-- Formation 5 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card service-card h-100">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold">Maîtrise de l'intelligence artificielle et ses applications</h5>
                            <p class="card-text text-muted">Maîtrisez les bases essentielles de l'IA et découvrez comment vous en servir dans votre domaine.</p>
                            <p class="text-primary fw-semibold">Fondamental pour tous les domaines</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="duration-badge">3 semaines</span>
                                <span class="price-tag">50$</span>
                            </div>
                            <a href="/inscription?formation=5" class="btn btn-primary w-100">S'inscrire</a>
                        </div>
                    </div>
                </div>
                
                <!-- Formation 6 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card service-card h-100">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold">Anglais Pratique Professionnel</h5>
                            <p class="card-text text-muted">Améliorez votre anglais professionnel pour exceller dans un environnement international.</p>
                            <p class="text-primary fw-semibold">Ouverture vers des opportunités globales</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="duration-badge">4 semaines</span>
                                <span class="price-tag">15$</span>
                            </div>
                            <a href="/inscription?formation=6" class="btn btn-primary w-100">S'inscrire</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

   <section id="services" class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col text-center">
                    <h2 class="section-title">Nos Services</h2>
                    <p class="lead text-muted">Nous proposons des services innovants pour accompagner votre transformation digitale</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card service-card h-100">
                        <div class="card-body p-4">
                            <div class="feature-icon">
                                <i class="fas fa-laptop-code"></i>
                            </div>
                            <h4 class="text-center fw-bold">Conception d'applications Web & Mobile</h4>
                            <p class="text-muted text-center">Nous concevons des solutions digitales performantes, modernes et adaptées à vos besoins, du site vitrine à l'application mobile multiplateforme.</p>
                            <p class="text-primary fw-semibold text-center">Pour booster votre visibilité et automatiser vos processus</p>
                            <button class="btn btn-success service-action-btn" data-bs-toggle="modal" data-bs-target="#modalApplication">
                                <i class="fas fa-code me-2"></i>Commander une application
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card service-card h-100">
                        <div class="card-body p-4">
                            <div class="feature-icon">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <h4 class="text-center fw-bold">Formations Professionnelles</h4>
                            <p class="text-muted text-center">Formez-vous aux compétences les plus recherchées : développement, marketing digital, bureautique, design graphique, et bien plus.</p>
                            <p class="text-primary fw-semibold text-center">Investissez dans votre avenir professionnel</p>
                            <button class="btn btn-success service-action-btn" data-bs-toggle="modal" data-bs-target="#modalFormation">
                                <i class="fas fa-graduation-cap me-2"></i>Demander une formation
                            </button>
                        </div>
                    </div>
                </div>
                 <div class="col-md-4">
                    <div class="card service-card h-100">
                        <div class="card-body p-4">
                            <div class="feature-icon">
                                <i class="fas fa-palette"></i>
                            </div>
                            <h4 class="text-center fw-bold">Conception Design</h4>
                            <p class="text-muted text-center">Obtenez les affiches, flyers, cartes de visite, maquettes et designs professionnels pour votre entreprise.</p>
                            <p class="text-primary fw-semibold text-center">Une identité visuelle qui fait la différence</p>
                            <button class="btn btn-success service-action-btn" data-bs-toggle="modal" data-bs-target="#modalDesign">
                                <i class="fas fa-palette me-2"></i>Demander une conception
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card service-card h-100">
                        <div class="card-body p-4">
                            <div class="feature-icon">
                                <i class="fas fa-digital-tachograph"></i>
                            </div>
                            <h4 class="text-center fw-bold">Digitalisation & Transformation Numérique</h4>
                            <p class="text-muted text-center">Accompagne les entreprises dans leur transition digitale : numérisation des processus, automatisation, outils collaboratifs, cybersécurité.</p>
                            <p class="text-primary fw-semibold text-center">Accélérez votre croissance grâce au numérique</p>
                            <button class="btn btn-success service-action-btn" data-bs-toggle="modal" data-bs-target="#modalDigitalisation">
                                <i class="fas fa-sync-alt me-2"></i>Demander un audit digital
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal pour Conception d'Applications -->
    <div class="modal fade" id="modalApplication" tabindex="-1" aria-labelledby="modalApplicationLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalApplicationLabel">
                        <i class="fas fa-laptop-code me-2"></i>Commander une Application
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formApplication">
                        @csrf
                        <input type="hidden" name="service_type" value="application">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nom complet *</label>
                                <input type="text" class="form-control" name="nom" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Entreprise</label>
                                <input type="text" class="form-control" name="entreprise">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Email *</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Téléphone *</label>
                                <input type="tel" class="form-control" name="telephone" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Type d'application *</label>
                            <select class="form-select" name="type_application" required>
                                <option value="">Sélectionnez le type</option>
                                <option value="web">Application Web</option>
                                <option value="mobile">Application Mobile</option>
                                <option value="desktop">Application Desktop</option>
                                <option value="fullstack">Solution Complète (Web + Mobile)</option>
                                <option value="ecommerce">Site E-commerce</option>
                                <option value="cms">Système de gestion de contenu</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Plateforme cible</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="plateforme[]" value="windows" id="win">
                                <label class="form-check-label" for="win">Windows</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="plateforme[]" value="mac" id="mac">
                                <label class="form-check-label" for="mac">MacOS</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="plateforme[]" value="ios" id="ios">
                                <label class="form-check-label" for="ios">iOS</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="plateforme[]" value="android" id="android">
                                <label class="form-check-label" for="android">Android</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="plateforme[]" value="web" id="web">
                                <label class="form-check-label" for="web">Web Responsive</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Fonctionnalités principales *</label>
                            <textarea class="form-control" name="fonctionnalites" rows="3" placeholder="Décrivez les fonctionnalités principales de votre application..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Public cible</label>
                            <input type="text" class="form-control" name="public_cible" placeholder="Ex: Entreprises, Particuliers, Étudiants...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Délai souhaité</label>
                            <select class="form-select" name="delai">
                                <option value="">Sélectionnez un délai</option>
                                <option value="urgent">Urgent (1-2 semaines)</option>
                                <option value="court">Court terme (1 mois)</option>
                                <option value="moyen">Moyen terme (2-3 mois)</option>
                                <option value="long">Long terme (+3 mois)</option>
                                <option value="flexible">Flexible</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Budget estimatif</label>
                            <select class="form-select" name="budget">
                                <option value="">Sélectionnez une fourchette</option>
                                <option value="500-1000">500$ - 1 000$</option>
                                <option value="1000-5000">1 000$ - 5 000$</option>
                                <option value="5000-10000">5 000$ - 10 000$</option>
                                <option value="10000-25000">10 000$ - 25 000$</option>
                                <option value="25000+">+25 000$</option>
                                <option value="a_definir">À définir</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Informations supplémentaires</label>
                            <textarea class="form-control" name="informations_supp" rows="3" placeholder="Toute information supplémentaire utile..."></textarea>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="accept_conditions" required>
                            <label class="form-check-label">
                                J'accepte que mes données soient utilisées pour traiter ma demande *
                            </label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" onclick="soumettreFormulaire('application')">
                        <div class="loading-spinner" id="spinner-application"></div>
                        <i class="fas fa-paper-plane me-2"></i>Envoyer la demande
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour Formations Professionnelles -->
    <div class="modal fade" id="modalFormation" tabindex="-1" aria-labelledby="modalFormationLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalFormationLabel">
                        <i class="fas fa-graduation-cap me-2"></i>Demander une Formation
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formFormation">
                        @csrf
                        <input type="hidden" name="service_type" value="formation">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nom complet *</label>
                                <input type="text" class="form-control" name="nom" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Entreprise/Organisation</label>
                                <input type="text" class="form-control" name="entreprise">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Email *</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Téléphone *</label>
                                <input type="tel" class="form-control" name="telephone" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Type de formation *</label>
                            <select class="form-select" name="type_formation" required>
                                <option value="">Sélectionnez le type</option>
                                <option value="individuel">Formation Individuelle</option>
                                <option value="groupe">Formation en Groupe</option>
                                <option value="entreprise">Formation en Entreprise</option>
                                <option value="sur_mesure">Formation Sur Mesure</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Domaine de formation *</label>
                            <select class="form-select" name="domaine_formation" required>
                                <option value="">Sélectionnez un domaine</option>
                                <option value="developpement">Développement Web & Mobile</option>
                                <option value="marketing">Marketing Digital</option>
                                <option value="design">Design Graphique</option>
                                <option value="bureautique">Bureautique</option>
                                <option value="ia">Intelligence Artificielle</option>
                                <option value="langues">Langues</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Formation spécifique</label>
                            <select class="form-select" name="formation_specifique">
                                <option value="">Sélectionnez une formation</option>
                                <option value="initiation_info">Initiation à l'informatique</option>
                                <option value="programmation">Programmation Web & Mobile</option>
                                <option value="marketing_digital">Marketing Digital & E-commerce</option>
                                <option value="graphisme">Graphisme (Canva & Photoshop)</option>
                                <option value="ia">Maîtrise de l'IA</option>
                                <option value="anglais">Anglais Professionnel</option>
                                <option value="autre">Autre formation</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nombre de participants</label>
                            <input type="number" class="form-control" name="nombre_participants" min="1" value="1">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Niveau des participants</label>
                            <select class="form-select" name="niveau">
                                <option value="">Sélectionnez un niveau</option>
                                <option value="debutant">Débutant</option>
                                <option value="intermediaire">Intermédiaire</option>
                                <option value="avance">Avancé</option>
                                <option value="mixte">Mixte</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Objectifs de la formation *</label>
                            <textarea class="form-control" name="objectifs" rows="3" placeholder="Quels sont vos objectifs d'apprentissage ?" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Préférence de format</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="format" value="presentiel" id="presentiel">
                                <label class="form-check-label" for="presentiel">Présentiel</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="format" value="en_ligne" id="en_ligne">
                                <label class="form-check-label" for="en_ligne">En ligne</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="format" value="hybride" id="hybride">
                                <label class="form-check-label" for="hybride">Hybride</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Disponibilités</label>
                            <textarea class="form-control" name="disponibilites" rows="2" placeholder="Vos disponibilités pour la formation..."></textarea>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="accept_conditions" required>
                            <label class="form-check-label">
                                J'accepte que mes données soient utilisées pour traiter ma demande *
                            </label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" onclick="soumettreFormulaire('formation')">
                        <div class="loading-spinner" id="spinner-formation"></div>
                        <i class="fas fa-paper-plane me-2"></i>Envoyer la demande
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour Design -->
    <div class="modal fade" id="modalDesign" tabindex="-1" aria-labelledby="modalDesignLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDesignLabel">
                        <i class="fas fa-palette me-2"></i>Demander une Conception Design
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formDesign">
                        @csrf
                        <input type="hidden" name="service_type" value="design">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nom complet *</label>
                                <input type="text" class="form-control" name="nom" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Entreprise</label>
                                <input type="text" class="form-control" name="entreprise">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Email *</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Téléphone *</label>
                                <input type="tel" class="form-control" name="telephone" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Type de design *</label>
                            <select class="form-select" name="type_design" required>
                                <option value="">Sélectionnez le type</option>
                                <option value="affiche">Affiche</option>
                                <option value="flyer">Flyer</option>
                                <option value="carte_visite">Carte de visite</option>
                                <option value="logo">Logo</option>
                                <option value="maquette">Maquette de site</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Description du projet *</label>
                            <textarea class="form-control" name="description" rows="3" placeholder="Décrivez votre projet de design..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Style souhaité</label>
                            <select class="form-select" name="style">
                                <option value="">Sélectionnez un style</option>
                                <option value="moderne">Moderne</option>
                                <option value="classique">Classique</option>
                                <option value="minimaliste">Minimaliste</option>
                                <option value="corporate">Corporate</option>
                                <option value="creatif">Créatif</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Couleurs préférées</label>
                            <input type="text" class="form-control" name="couleurs" placeholder="Ex: Bleu, blanc, rouge">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Délai souhaité</label>
                            <select class="form-select" name="delai">
                                <option value="">Sélectionnez un délai</option>
                                <option value="urgent">Urgent (24-48h)</option>
                                <option value="court">Court terme (1 semaine)</option>
                                <option value="moyen">Moyen terme (2-3 semaines)</option>
                                <option value="long">Long terme (+1 mois)</option>
                            </select>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="accept_conditions" required>
                            <label class="form-check-label">
                                J'accepte que mes données soient utilisées pour traiter ma demande *
                            </label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" onclick="soumettreFormulaire('design')">
                        <div class="loading-spinner" id="spinner-design"></div>
                        <i class="fas fa-paper-plane me-2"></i>Envoyer la demande
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour Digitalisation -->
    <div class="modal fade" id="modalDigitalisation" tabindex="-1" aria-labelledby="modalDigitalisationLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDigitalisationLabel">
                        <i class="fas fa-sync-alt me-2"></i>Demander un Audit Digital
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formDigitalisation">
                        @csrf
                        <input type="hidden" name="service_type" value="digitalisation">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nom complet *</label>
                                <input type="text" class="form-control" name="nom" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Entreprise *</label>
                                <input type="text" class="form-control" name="entreprise" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Email *</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Téléphone *</label>
                                <input type="tel" class="form-control" name="telephone" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Secteur d'activité *</label>
                            <select class="form-select" name="secteur" required>
                                <option value="">Sélectionnez un secteur</option>
                                <option value="commerce">Commerce</option>
                                <option value="services">Services</option>
                                <option value="industrie">Industrie</option>
                                <option value="sante">Santé</option>
                                <option value="education">Éducation</option>
                                <option value="banque">Banque/Finance</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Taille de l'entreprise</label>
                            <select class="form-select" name="taille_entreprise">
                                <option value="">Sélectionnez la taille</option>
                                <option value="tpe">TPE (1-9 employés)</option>
                                <option value="pme">PME (10-49 employés)</option>
                                <option value="eti">ETI (50-249 employés)</option>
                                <option value="ge">Grande Entreprise (+250 employés)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Services de digitalisation souhaités *</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="services[]" value="audit" id="audit">
                                <label class="form-check-label" for="audit">Audit digital complet</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="services[]" value="site_web" id="site_web">
                                <label class="form-check-label" for="site_web">Création site web</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="services[]" value="ecommerce" id="ecommerce">
                                <label class="form-check-label" for="ecommerce">Solution e-commerce</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="services[]" value="crm" id="crm">
                                <label class="form-check-label" for="crm">CRM et gestion client</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="services[]" value="automatisation" id="automatisation">
                                <label class="form-check-label" for="automatisation">Automatisation des processus</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="services[]" value="cloud" id="cloud">
                                <label class="form-check-label" for="cloud">Migration vers le cloud</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="services[]" value="cybersecurite" id="cybersecurite">
                                <label class="form-check-label" for="cybersecurite">Cybersécurité</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="services[]" value="formation" id="formation_digi">
                                <label class="form-check-label" for="formation_digi">Formation des équipes</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Niveau actuel de digitalisation</label>
                            <select class="form-select" name="niveau_digitalisation">
                                <option value="">Sélectionnez le niveau</option>
                                <option value="debutant">Débutant (peu d'outils digitaux)</option>
                                <option value="intermediaire">Intermédiaire (quelques outils)</option>
                                <option value="avance">Avancé (bonne maîtrise)</option>
                                <option value="expert">Expert (très digitalisé)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Problématiques actuelles *</label>
                            <textarea class="form-control" name="problematiques" rows="3" placeholder="Quels sont vos défis actuels ? Quels problèmes souhaitez-vous résoudre ?" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Objectifs de digitalisation *</label>
                            <textarea class="form-control" name="objectifs" rows="3" placeholder="Que souhaitez-vous accomplir avec la digitalisation ?" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Budget estimatif</label>
                            <select class="form-select" name="budget">
                                <option value="">Sélectionnez une fourchette</option>
                                <option value="1000-5000">1 000$ - 5 000$</option>
                                <option value="5000-15000">5 000$ - 15 000$</option>
                                <option value="15000-30000">15 000$ - 30 000$</option>
                                <option value="30000+">+30 000$</option>
                                <option value="a_definir">À définir après audit</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Délai souhaité</label>
                            <select class="form-select" name="delai">
                                <option value="">Sélectionnez un délai</option>
                                <option value="urgent">Urgent (1-2 mois)</option>
                                <option value="court">Court terme (3-6 mois)</option>
                                <option value="moyen">Moyen terme (6-12 mois)</option>
                                <option value="long">Long terme (+1 an)</option>
                            </select>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="accept_conditions" required>
                            <label class="form-check-label">
                                J'accepte que mes données soient utilisées pour traiter ma demande *
                            </label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" onclick="soumettreFormulaire('digitalisation')">
                        <div class="loading-spinner" id="spinner-digitalisation"></div>
                        <i class="fas fa-paper-plane me-2"></i>Envoyer la demande
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Pourquoi Nous Choisir -->
    <section id="presentation" class="py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col text-center">
                    <h2 class="section-title">Pourquoi Choisir NOREVIA ?</h2>
                    <p class="lead text-muted">Nous nous engageons à vous offrir une expérience de formation exceptionnelle avec des résultats concrets</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-3 text-center">
                    <div class="feature-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h5>Formateurs Expérimentés</h5>
                    <p class="text-muted">Notre équipe de formateurs qualifiés vous accompagne avec expertise et pédagogie</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="feature-icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h5>Méthode Pratique et Accessible</h5>
                    <p class="text-muted">Apprentissage concret avec des projets réels et une approche adaptée à tous les niveaux</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="feature-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h5>Certification Garantie</h5>
                    <p class="text-muted">Obtenez votre certificat reconnu à la fin de chaque formation pour valoriser vos compétences</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h5>Horaires Flexibles</h5>
                    <p class="text-muted">Formations adaptées à votre emploi du temps avec des options en présentiel et en ligne</p>
                </div>
            </div>
            
            <!-- Statistiques -->
            <div class="row mt-5 pt-5">
                <div class="col-md-3 text-center">
                    <div class="stat-number">150+</div>
                    <p class="text-muted fw-semibold">Étudiants formés</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="stat-number">95%</div>
                    <p class="text-muted fw-semibold">Taux de satisfaction</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="stat-number">2+</div>
                    <p class="text-muted fw-semibold">Années d'expérience</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="stat-number">50+</div>
                    <p class="text-muted fw-semibold">Projets réalisés</p>
                </div>
            </div>
        </div>
    </section>

        <!-- Section Pourquoi Nous Choisir -->
    <section id="presentation" class="py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col text-center">
                    <h2 class="section-title">Nos Produits</h2>
                    <p class="lead text-muted">Nos différents produits et services disponibles sur notre plateforme</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-3 text-center">
                    <div class="feature-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h5>Mombongo</h5>
                    <p class="text-muted">Notre équipe de formateurs qualifiés vous accompagne avec expertise et pédagogie</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="feature-icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h5>Norevia Academy</h5>
                    <p class="text-muted">Apprentissage concret avec des projets réels et une approche adaptée à tous les niveaux</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="feature-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h5>Taalima</h5>
                    <p class="text-muted">Obtenez votre certificat reconnu à la fin de chaque formation pour valoriser vos compétences</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h5>iJob</h5>
                    <p class="text-muted">Formations adaptées à votre emploi du temps avec des options en présentiel et en ligne</p>
                </div>
            </div>
            
            <!-- Statistiques -->
            <div class="row mt-5 pt-5">
                <div class="col-md-3 text-center">
                    <div class="stat-number">150+</div>
                    <p class="text-muted fw-semibold">Étudiants formés</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="stat-number">95%</div>
                    <p class="text-muted fw-semibold">Taux de satisfaction</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="stat-number">2+</div>
                    <p class="text-muted fw-semibold">Années d'expérience</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="stat-number">50+</div>
                    <p class="text-muted fw-semibold">Projets réalisés</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Contact -->
    <section id="contact" class="contact-section py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col text-center">
                    <h2 class="section-title">Contactez-nous</h2>
                    <p class="lead text-muted">Avez-vous besoin d'un service de qualité ? Nous sommes là pour répondre à toutes vos questions</p>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <h4 class="card-title fw-bold mb-4">Informations de Contact</h4>
                            
                            <div class="d-flex align-items-start mb-3">
                                <i class="fas fa-envelope text-primary me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Email</h6>
                                    <p class="text-muted mb-0">noreviasarl@gmail.com</p>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-start mb-3">
                                <i class="fab fa-whatsapp text-success me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">WhatsApp</h6>
                                    <p class="text-muted mb-0">Discuter sur WhatsApp</p>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-start mb-3">
                                <i class="fas fa-phone text-primary me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Téléphone</h6>
                                    <p class="text-muted mb-0">+243 890 326 858</p>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-start mb-3">
                                <i class="fas fa-map-marker-alt text-danger me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Adresse</h6>
                                    <p class="text-muted mb-0">Avenue des écuries<br>Kinshasa, RDC</p>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <h6 class="fw-bold mb-3">Horaires d'ouverture</h6>
                            <div class="row text-muted small">
                                <div class="col-6">Lundi - Vendredi</div>
                                <div class="col-6">8h30 - 18h00</div>
                                <div class="col-6">Samedi</div>
                                <div class="col-6">9h00 - 13h00</div>
                                <div class="col-6">Dimanche</div>
                                <div class="col-6">Fermé</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-4">Envoyez-nous un message</h4>
                            <form>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Nom complet *</label>
                                        <input type="text" class="form-control" placeholder="Votre nom complet">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Adresse email *</label>
                                        <input type="email" class="form-control" placeholder="votre@email.com">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Message *</label>
                                    <textarea class="form-control" rows="5" placeholder="Décrivez votre projet ou posez votre question..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>Envoyer le message
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="mb-3">
                        <img src="https://via.placeholder.com/30x30/ffffff/2c3e50?text=N" alt="NOREVIA" class="me-2">
                        NOREVIA
                    </h5>
                    <p>NOREVIA est votre partenaire de confiance pour développer vos compétences professionnelles. Nous offrons des formations de qualité adaptées aux besoins du marché moderne.</p>
                </div>
                <div class="col-lg-2 mb-4">
                    <h5 class="mb-3">Navigation</h5>
                    <ul class="list-unstyled">
                        <li><a href="#accueil" class="text-light text-decoration-none">Accueil</a></li>
                        <li><a href="#formations" class="text-light text-decoration-none">Formations</a></li>
                        <li><a href="#contact" class="text-light text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5 class="mb-3">Contact</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            noreviasarl@gmail.com
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone me-2"></i>
                            +243 890 326 858
                        </li>
                        <li>
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Avenue des écuries, Kinshasa, RDC
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5 class="mb-3">Réseaux sociaux</h5>
                    <div class="social-links">
                        <a href="#" class="text-light me-3"><i class="fab fa-facebook-f fa-lg"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-linkedin-in fa-lg"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-instagram fa-lg"></i></a>
                    </div>
                </div>
            </div>
            <hr class="bg-light">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0">Copyright © NOREVIA 2025. Tous droits réservés.</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="#privacy" class="text-light text-decoration-none me-3">Politique de confidentialité</a>
                    <a href="#contact" class="text-light text-decoration-none">Conditions d'utilisation</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Smooth scroll pour les ancres
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });


    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    

// Variables globales
let currentStep = 1;
let verificationTimer = null;
let resendCooldown = 60;

// Fonction pour changer d'étape dans l'inscription
function nextStep(step) {
    console.log("nextStep appelée avec step:", step);
    
    if (step === 2) {
        // Valider l'étape 1 avant de continuer
        const email = document.querySelector('#registerForm input[name="email"]');
        const password = document.querySelector('#registerForm input[name="password"]');
        const confirmPassword = document.querySelector('#registerForm input[name="password_confirmation"]');
        const acceptTerms = document.getElementById('acceptTerms');
        
        if (!email || !password || !confirmPassword) {
            showAlert('registerAlert', 'Veuillez remplir tous les champs obligatoires.', 'error');
            return;
        }
        
        if (!email.value) {
            showAlert('registerAlert', 'Veuillez entrer votre adresse email.', 'error');
            return;
        }
        
        if (!password.value) {
            showAlert('registerAlert', 'Veuillez entrer votre mot de passe.', 'error');
            return;
        }
        
        if (password.value !== confirmPassword.value) {
            showAlert('registerAlert', 'Les mots de passe ne correspondent pas.', 'error');
            return;
        }
        
        if (!acceptTerms || !acceptTerms.checked) {
            showAlert('registerAlert', 'Veuillez accepter les conditions d\'utilisation.', 'error');
            return;
        }
    }
    
    // Cacher toutes les étapes
    document.querySelectorAll('.form-step').forEach(stepElement => {
        stepElement.classList.remove('active');
    });
    
    // Afficher l'étape demandée
    const stepElement = document.getElementById(`step${step}`);
    if (stepElement) {
        stepElement.classList.add('active');
        currentStep = step;
    } else {
        console.error(`Élément step${step} non trouvé`);
    }
}

function prevStep(step) {
    document.querySelectorAll('.form-step').forEach(stepElement => {
        stepElement.classList.remove('active');
    });
    
    const stepElement = document.getElementById(`step${step}`);
    if (stepElement) {
        stepElement.classList.add('active');
        currentStep = step;
    }
}

// Fonction pour afficher/masquer le mot de passe
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    if (!input) return;
    
    const icon = input.parentElement.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Initialisation au chargement
document.addEventListener('DOMContentLoaded', function() {
    console.log("DOM chargé - initialisation des événements");
    
    // Gestion des tabs d'authentification
    const authTabs = document.querySelectorAll('#authTabs button');
    authTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            // Réinitialiser les formulaires
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');
            
            if (loginForm) loginForm.reset();
            if (registerForm) {
                registerForm.reset();
                // Réinitialiser les étapes
                document.querySelectorAll('.form-step').forEach(step => step.classList.remove('active'));
                const step1 = document.getElementById('step1');
                if (step1) step1.classList.add('active');
                currentStep = 1;
            }
            
            // Effacer les alertes
            clearAlerts();
        });
    });
    
    // Gestion de la soumission du formulaire de connexion
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleLogin(e);
        });
    }
    
    // Gestion de la soumission du formulaire d'inscription
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleRegister(e);
        });
    }
    
    // Gestion du mot de passe oublié
    const forgotPasswordForm = document.getElementById('forgotPasswordForm');
    if (forgotPasswordForm) {
        forgotPasswordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleForgotPassword(e);
        });
    }
    
    // Vérification de la force du mot de passe en temps réel
    const regPassword = document.getElementById('regPassword');
    if (regPassword) {
        regPassword.addEventListener('input', function() {
            checkPasswordStrength(this.value);
        });
    }
    
    // Initialiser les inputs de code de vérification
    initVerificationCodeInputs();
});

// Fonction pour naviguer vers Mes formations
async function navigateToFormations() {
    console.log('Navigation vers Mes formations depuis le sidebar');
    
    // Vérifier si l'utilisateur est connecté
    const token = localStorage.getItem('auth_token');
    const user = localStorage.getItem('user');
    
    if (token && user) {
        try {
            // Vérifier la validité du token
            const response = await fetch('/user', {
                method: 'GET',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });
            
            if (response.ok) {
                // Utilisateur authentifié - rediriger vers la page
                console.log('Utilisateur authentifié, redirection vers /mes-formations');
                window.location.href = '/mes-formations';
            } else {
                // Token invalide ou expiré
                console.log('Token invalide, déconnexion nécessaire');
                await logout();
                openLoginModalWithMessage('Votre session a expiré. Veuillez vous reconnecter.', '/mes-formations');
            }
        } catch (error) {
            console.error('Erreur de vérification:', error);
            openLoginModalWithMessage('Erreur de connexion. Veuillez vous reconnecter.', '/mes-formations');
        }
    } else {
        // Utilisateur non connecté
        console.log('Utilisateur non connecté, ouverture du modal');
        openLoginModalWithMessage('Veuillez vous connecter pour accéder à vos formations.', '/mes-formations');
    }
}

// Fonction utilitaire pour ouvrir le modal de connexion avec un message
function openLoginModalWithMessage(message, redirectUrl = null) {
    // Stocker l'URL de redirection après connexion
    if (redirectUrl) {
        localStorage.setItem('redirect_after_login', redirectUrl);
    }
    
    // Fermer le sidebar d'abord
    const sidebarMenu = document.getElementById('sidebarMenu');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const sidebarToggle = document.getElementById('sidebarToggle');
    
    if (sidebarMenu && sidebarMenu.classList.contains('active')) {
        sidebarMenu.classList.remove('active');
        if (sidebarOverlay) sidebarOverlay.classList.remove('active');
        document.body.classList.remove('sidebar-open');
        
        if (sidebarToggle) {
            const icon = sidebarToggle.querySelector('i');
            if (icon) {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        }
    }
    
    // Ouvrir le modal de connexion
    const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
    loginModal.show();
    
    // Basculer vers l'onglet connexion
    setTimeout(() => {
        const loginTab = document.getElementById('login-tab');
        if (loginTab) loginTab.click();
        
        // Afficher le message
        showAlert('loginAlert', message, 'info');
    }, 500);
}

// Fonction pour basculer vers l'onglet login
function switchToLogin() {
    const loginTab = document.getElementById('login-tab');
    if (loginTab) {
        loginTab.click();
    }
}

// Vérifier la disponibilité de l'email
function checkEmailAvailability() {
    const emailInput = document.querySelector('#registerForm input[name="email"]');
    const email = emailInput.value;
    const checkSpan = document.getElementById('emailCheck');
    
    if (!email || !email.includes('@')) {
        showEmailCheck('Format d\'email invalide', 'error');
        return;
    }
    
    // Simuler la vérification (à remplacer par un appel API réel)
    setTimeout(() => {
        showEmailCheck('Email disponible', 'success');
    }, 500);
}

function showEmailCheck(message, type) {
    const checkSpan = document.getElementById('emailCheck');
    if (!checkSpan) return;
    
    checkSpan.textContent = message;
    checkSpan.className = type === 'success' ? 'text-success' : 'text-danger';
    checkSpan.classList.remove('d-none');
    
    setTimeout(() => {
        checkSpan.classList.add('d-none');
    }, 3000);
}

// Vérifier la force du mot de passe
function checkPasswordStrength(password) {
    const strengthBar = document.getElementById('passwordStrengthBar');
    if (!strengthBar) return;
    
    let strength = 0;
    
    if (password.length >= 8) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[^A-Za-z0-9]/.test(password)) strength++;
    
    const percentage = (strength / 5) * 100;
    strengthBar.style.width = `${percentage}%`;
    
    if (strength <= 2) {
        strengthBar.style.backgroundColor = '#dc3545';
    } else if (strength <= 4) {
        strengthBar.style.backgroundColor = '#ffc107';
    } else {
        strengthBar.style.backgroundColor = '#28a745';
    }
}

// Initialiser les inputs de code de vérification
function initVerificationCodeInputs() {
    document.querySelectorAll('.verification-code input').forEach(input => {
        input.addEventListener('input', function(e) {
            const index = parseInt(this.getAttribute('data-index'));
            const form = this.getAttribute('data-form') || 'forgot';
            const codeId = form === 'register' ? 'verificationCode2' : 'verificationCode';
            
            // Déplacer le focus vers l'input suivant
            if (this.value.length === 1 && index < 6) {
                const nextInput = document.querySelector(`.verification-code input[data-index="${index + 1}"][data-form="${form}"]`);
                if (nextInput) nextInput.focus();
            }
            
            // Mettre à jour le code caché
            updateVerificationCode(form);
        });
        
        input.addEventListener('keydown', function(e) {
            const index = parseInt(this.getAttribute('data-index'));
            const form = this.getAttribute('data-form') || 'forgot';
            
            // Permettre de naviguer avec les flèches
            if (e.key === 'ArrowLeft' && index > 1) {
                e.preventDefault();
                const prevInput = document.querySelector(`.verification-code input[data-index="${index - 1}"][data-form="${form}"]`);
                if (prevInput) prevInput.focus();
            }
            
            if (e.key === 'ArrowRight' && index < 6) {
                e.preventDefault();
                const nextInput = document.querySelector(`.verification-code input[data-index="${index + 1}"][data-form="${form}"]`);
                if (nextInput) nextInput.focus();
            }
            
            // Effacer et revenir en arrière
            if (e.key === 'Backspace' && !this.value && index > 1) {
                e.preventDefault();
                const prevInput = document.querySelector(`.verification-code input[data-index="${index - 1}"][data-form="${form}"]`);
                if (prevInput) {
                    prevInput.value = '';
                    prevInput.focus();
                }
            }
        });
    });
}

// Mettre à jour le code de vérification caché
function updateVerificationCode(form = 'forgot') {
    const codeId = form === 'register' ? 'verificationCode2' : 'verificationCode';
    const codeInputs = document.querySelectorAll(`.verification-code input[data-form="${form}"]`);
    let code = '';
    
    codeInputs.forEach(input => {
        code += input.value;
    });
    
    const codeInput = document.getElementById(codeId);
    if (codeInput) {
        codeInput.value = code;
    }
}

// Afficher une alerte
function showAlert(containerId, message, type = 'error') {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    const alertClass = type === 'error' ? 'alert-error' : 
                      type === 'success' ? 'alert-success' : 'alert-info';
    
    container.innerHTML = `
        <div class="alert-auth ${alertClass}">
            <i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'check-circle'} me-2"></i>
            ${message}
        </div>
    `;
    
    // Auto-dismiss pour les succès
    if (type === 'success') {
        setTimeout(() => {
            container.innerHTML = '';
        }, 5000);
    }
}

// Effacer toutes les alertes
function clearAlerts() {
    document.querySelectorAll('[id$="Alert"]').forEach(alert => {
        if (alert) alert.innerHTML = '';
    });
}

// ========== HANDLERS PRINCIPAUX ==========

// Connexion
async function handleLogin(e) {
    e.preventDefault();
    const form = e.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    
    if (!form.checkValidity()) {
        showAlert('loginAlert', 'Veuillez remplir tous les champs.', 'error');
        return;
    }
    
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Afficher l'état de chargement
    submitBtn.classList.add('btn-loading');
    
    try {
        const response = await fetch('/auth/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showAlert('loginAlert', 'Connexion réussie !', 'success');
            
            // Stocker le token et les infos utilisateur
            if (result.token) {
                localStorage.setItem('auth_token', result.token);
            }
            if (result.user) {
                localStorage.setItem('user', JSON.stringify(result.user));
            }
            
            // Mettre à jour l'interface
            updateUIForLoggedInUser(result.user);
            
            // Fermer le modal après 1.5 secondes
            setTimeout(() => {
                const loginModal = bootstrap.Modal.getInstance(document.getElementById('loginModal'));
                if (loginModal) loginModal.hide();
                
                // Rediriger vers le dashboard si spécifié
                if (result.redirect) {
                    window.location.href = result.redirect;
                }
            }, 1500);
        } else {
            // Message d'erreur spécifique pour vérification d'email
            if (result.message && result.message.includes('email') && result.message.includes('vérifier')) {
                showAlert('loginAlert', 'Veuillez vérifier votre email. <a href="#" onclick="resendVerificationEmail()" class="text-accent">Renvoyer l\'email de vérification</a>', 'error');
            } else {
                showAlert('loginAlert', result.message || 'Email ou mot de passe incorrect.', 'error');
            }
            submitBtn.classList.remove('btn-loading');
        }
    } catch (error) {
        console.error('Login error:', error);
        showAlert('loginAlert', 'Erreur de connexion. Veuillez réessayer.', 'error');
        submitBtn.classList.remove('btn-loading');
    }
}

// Fonction pour renvoyer l'email de vérification
async function resendVerificationEmail() {
    const email = document.querySelector('#loginForm input[name="email"]').value;
    
    if (!email) {
        showAlert('loginAlert', 'Veuillez entrer votre email.', 'error');
        return;
    }
    
    try {
        const response = await fetch('/auth/email/resend', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ email: email })
        });
        
        const result = await response.json();
        
        if (result.success) {
            showAlert('loginAlert', 'Email de vérification envoyé ! Vérifiez votre boîte mail.', 'success');
        } else {
            showAlert('loginAlert', result.message || 'Erreur lors de l\'envoi.', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('loginAlert', 'Erreur réseau.', 'error');
    }
}
    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // ========== CONFIGURATION ==========
        const API_URL = '/auth'; // URL de votre API
        let currentStep = 1;
        let verificationTimer = null;
        let resendCooldown = 60;

        // ========== FONCTIONS UTILITAIRES ==========

        // Smooth scroll pour les ancres
        function initSmoothScroll() {
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        }

        // Afficher/masquer le mot de passe
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            if (!input) return;
            
            const icon = input.parentElement.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Afficher une alerte
        function showAlert(containerId, message, type = 'error') {
            const container = document.getElementById(containerId);
            if (!container) return;
            
            const alertClass = type === 'error' ? 'alert-error' : 
                            type === 'success' ? 'alert-success' : 'alert-info';
            
            container.innerHTML = `
                <div class="alert-auth ${alertClass}">
                    <i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'check-circle'} me-2"></i>
                    ${message}
                </div>
            `;
            
            // Auto-dismiss pour les succès
            if (type === 'success') {
                setTimeout(() => {
                    container.innerHTML = '';
                }, 5000);
            }
        }

        // Effacer toutes les alertes
        function clearAlerts() {
            document.querySelectorAll('[id$="Alert"]').forEach(alert => {
                if (alert) alert.innerHTML = '';
            });
        }

        // ========== GESTION DES ÉTAPES D'INSCRIPTION ==========

        function nextStep(step) {
            console.log("nextStep appelée avec step:", step);
            
            if (step === 2) {
                // Valider l'étape 1 avant de continuer
                const email = document.querySelector('#registerForm input[name="email"]');
                const password = document.querySelector('#registerForm input[name="password"]');
                const confirmPassword = document.querySelector('#registerForm input[name="password_confirmation"]');
                const acceptTerms = document.getElementById('acceptTerms');
                
                if (!email || !password || !confirmPassword) {
                    showAlert('registerAlert', 'Veuillez remplir tous les champs obligatoires.', 'error');
                    return;
                }
                
                if (!email.value) {
                    showAlert('registerAlert', 'Veuillez entrer votre adresse email.', 'error');
                    return;
                }
                
                if (!password.value) {
                    showAlert('registerAlert', 'Veuillez entrer votre mot de passe.', 'error');
                    return;
                }
                
                if (password.value !== confirmPassword.value) {
                    showAlert('registerAlert', 'Les mots de passe ne correspondent pas.', 'error');
                    return;
                }
                
                if (!acceptTerms || !acceptTerms.checked) {
                    showAlert('registerAlert', 'Veuillez accepter les conditions d\'utilisation.', 'error');
                    return;
                }
            }
            
            // Cacher toutes les étapes
            document.querySelectorAll('.form-step').forEach(stepElement => {
                stepElement.classList.remove('active');
            });
            
            // Afficher l'étape demandée
            const stepElement = document.getElementById(`step${step}`);
            if (stepElement) {
                stepElement.classList.add('active');
                currentStep = step;
            } else {
                console.error(`Élément step${step} non trouvé`);
            }
        }

        function prevStep(step) {
            document.querySelectorAll('.form-step').forEach(stepElement => {
                stepElement.classList.remove('active');
            });
            
            const stepElement = document.getElementById(`step${step}`);
            if (stepElement) {
                stepElement.classList.add('active');
                currentStep = step;
            }
        }

        // ========== GESTION DE L'INSCRIPTION ==========

async function handleRegister(e) {
    e.preventDefault();
    console.log('handleRegister appelé');
    
    const form = e.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    
    // Récupérer les données
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Ajouter la confirmation du mot de passe si manquante
    if (!data.password_confirmation) {
        data.password_confirmation = data.password;
    }
    
    // Convertir accept_terms
    const acceptTerms = document.getElementById('acceptTerms');
    if (acceptTerms) {
        data.accept_terms = acceptTerms.checked ? '1' : '0';
    }
    
    console.log('Données à envoyer:', data);
    
    submitBtn.classList.add('btn-loading');
    
    try {
        const response = await fetch('/auth/register', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const text = await response.text();
        console.log('Réponse brute:', text.substring(0, 500));
        
        try {
            const result = JSON.parse(text);
            console.log('JSON parsé:', result);
            
            if (result.success) {
                showAlert('registerAlert', 'Inscription réussie ! Connexion en cours...', 'success');
                
                // Stocker directement le token et les infos utilisateur
                if (result.token) {
                    localStorage.setItem('auth_token', result.token);
                }
                if (result.user) {
                    localStorage.setItem('user', JSON.stringify(result.user));
                }
                
                // Mettre à jour l'interface immédiatement
                updateUIForLoggedInUser(result.user);
                
                // Fermer le modal après 1.5 secondes
                setTimeout(() => {
                    const loginModal = bootstrap.Modal.getInstance(document.getElementById('loginModal'));
                    if (loginModal) loginModal.hide();
                    
                    // Optionnel : rediriger vers le dashboard
                    if (result.redirect) {
                        window.location.href = result.redirect;
                    }
                }, 1500);
                
            } else {
                // Afficher les erreurs de validation
                if (result.errors) {
                    let errorMessages = '';
                    for (const field in result.errors) {
                        errorMessages += result.errors[field].join('<br>') + '<br>';
                    }
                    showAlert('registerAlert', errorMessages, 'error');
                } else {
                    showAlert('registerAlert', result.message || 'Erreur lors de l\'inscription.', 'error');
                }
            }
        } catch (jsonError) {
            console.error('Erreur parsing JSON:', jsonError);
            
            if (text.includes('<!DOCTYPE html>')) {
                showAlert('registerAlert', 'Erreur serveur. Veuillez réessayer.', 'error');
            } else {
                showAlert('registerAlert', 'Erreur: ' + text.substring(0, 100), 'error');
            }
        }
        
    } catch (error) {
        console.error('Erreur fetch:', error);
        showAlert('registerAlert', 'Erreur réseau: ' + error.message, 'error');
    } finally {
        submitBtn.classList.remove('btn-loading');
    }
}

// ========== GESTION DE L'ÉTAT DE CONNEXION ==========

// Vérifier si l'utilisateur est connecté au chargement
// Vérifier si l'utilisateur est connecté au chargement
function checkAuthStatus() {
    const token = localStorage.getItem('auth_token');
    const user = localStorage.getItem('user');
    
    if (token && user) {
        const userData = JSON.parse(user);
        updateUIForLoggedInUser(userData);
        
        // Afficher le bouton toggle
        const sidebarToggle = document.getElementById('sidebarToggle');
        if (sidebarToggle) {
            sidebarToggle.classList.remove('d-none');
        }
        
        return true;
    } else {
        // Cacher le bouton toggle si non connecté
        const sidebarToggle = document.getElementById('sidebarToggle');
        if (sidebarToggle) {
            sidebarToggle.classList.add('d-none');
        }
        
        // Cacher le sidebar
        const sidebarMenu = document.getElementById('sidebarMenu');
        if (sidebarMenu) {
            sidebarMenu.classList.add('d-none');
        }
        
        return false;
    }
}

// Mettre à jour l'interface pour un utilisateur connecté
// Mettre à jour l'interface pour un utilisateur connecté
function updateUIForLoggedInUser(user) {
    console.log('Mise à jour interface pour utilisateur connecté:', user);
    
    // Masquer boutons invités
    const guestButtons = document.getElementById('guestButtons');
    const userButtons = document.getElementById('userButtons');
    const userMenu = document.getElementById('userMenu');
    
    if (guestButtons) guestButtons.classList.add('d-none');
    if (userButtons) userButtons.classList.remove('d-none');
    if (userMenu) userMenu.classList.remove('d-none');
    
    // Mettre à jour les infos utilisateur dans la navbar
    if (user && document.getElementById('userName')) {
        if (user.nom_complet) {
            document.getElementById('userName').textContent = user.nom_complet;
        } else if (user.nom && user.prenom) {
            document.getElementById('userName').textContent = `${user.prenom} ${user.nom}`;
        } else if (user.email) {
            document.getElementById('userName').textContent = user.email;
        }
    }
    
    // Afficher le sidebar menu
    const sidebarMenu = document.getElementById('sidebarMenu');
    if (sidebarMenu) {
        sidebarMenu.classList.remove('d-none');
        
        // Mettre à jour les infos dans le sidebar
        const sidebarUserName = document.getElementById('sidebarUserName');
        const sidebarUserEmail = document.getElementById('sidebarUserEmail');
        
        if (sidebarUserName && user.nom_complet) {
            sidebarUserName.textContent = user.nom_complet;
        }
        
        if (sidebarUserEmail && user.email) {
            sidebarUserEmail.textContent = user.email;
        }
        
        // Mettre à jour l'avatar si disponible
        if (user.avatar) {
            const sidebarUserAvatar = document.getElementById('sidebarUserAvatar');
            if (sidebarUserAvatar) {
                sidebarUserAvatar.innerHTML = `<img src="${user.avatar}" alt="Avatar" style="width: 100%; height: 100%; border-radius: 50%;">`;
            }
        }
        
        // Initialiser le sidebar toggle
        initSidebarToggle();
    }
    
    // Optionnel : Afficher une notification de bienvenue
    showWelcomeNotification(user);
}

// Gérer l'ouverture/fermeture du sidebar
function initSidebarToggle() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarMenu = document.getElementById('sidebarMenu');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    
    if (sidebarToggle && sidebarMenu) {
        sidebarToggle.addEventListener('click', function() {
            sidebarMenu.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
            document.body.classList.toggle('sidebar-open');
            
            // Changer l'icône
            const icon = this.querySelector('i');
            if (sidebarMenu.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
    }
    
    // Fermer le sidebar en cliquant sur l'overlay
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function() {
            sidebarMenu.classList.remove('active');
            this.classList.remove('active');
            document.body.classList.remove('sidebar-open');
            
            // Réinitialiser l'icône
            const icon = sidebarToggle.querySelector('i');
            if (icon) {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
    }
    
    // Fermer le sidebar en cliquant sur un lien (mobile)
    document.querySelectorAll('#sidebarMenu .nav-link').forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 991) {
                sidebarMenu.classList.remove('active');
                sidebarOverlay.classList.remove('active');
                document.body.classList.remove('sidebar-open');
                
                const icon = sidebarToggle.querySelector('i');
                if (icon) {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            }
        });
    });
}

// Vérifier la taille de l'écran au redimensionnement
window.addEventListener('resize', function() {
    const sidebarMenu = document.getElementById('sidebarMenu');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const sidebarToggle = document.getElementById('sidebarToggle');
    
    if (window.innerWidth > 991) {
        // Sur desktop, sidebar toujours visible
        if (sidebarMenu) {
            sidebarMenu.classList.remove('active');
            sidebarMenu.style.transform = 'translateX(0)';
        }
        if (sidebarOverlay) {
            sidebarOverlay.classList.remove('active');
        }
        if (sidebarToggle) {
            const icon = sidebarToggle.querySelector('i');
            if (icon) {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        }
        document.body.classList.remove('sidebar-open');
    } else {
        // Sur mobile, sidebar cachée
        if (sidebarMenu) {
            sidebarMenu.style.transform = 'translateX(-100%)';
        }
    }
});
// Afficher une notification de bienvenue
function showWelcomeNotification(user) {
    const userName = user.nom_complet || user.email;
    showAlert('registerAlert', `Bienvenue ${userName} ! Vous êtes maintenant connecté.`, 'success');
    
    // Masquer l'alerte après 5 secondes
    setTimeout(() => {
        const alert = document.getElementById('registerAlert');
        if (alert) alert.innerHTML = '';
    }, 5000);
}

// Déconnexion
// Déconnexion
async function logout() {
    const token = localStorage.getItem('auth_token');
    
    try {
        // Appeler l'API de déconnexion
        await fetch('/auth/logout', {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
    } catch (error) {
        console.error('Erreur déconnexion:', error);
    }
    
    // Nettoyer le localStorage
    localStorage.removeItem('auth_token');
    localStorage.removeItem('user');
    
    // Cacher le sidebar menu
    const sidebarMenu = document.getElementById('sidebarMenu');
    if (sidebarMenu) {
        sidebarMenu.classList.add('d-none');
    }
    
    // Cacher le bouton toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    if (sidebarToggle) {
        sidebarToggle.classList.add('d-none');
    }
    
    // Cacher l'overlay
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    if (sidebarOverlay) {
        sidebarOverlay.classList.remove('active');
    }
    
    // Réinitialiser le body
    document.body.classList.remove('sidebar-open');
    
    // Recharger la page
    window.location.reload();
}

        // ========== GESTION DE LA CONNEXION ==========

       async function handleLogin(e) {
    e.preventDefault();
    const form = e.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    
    if (!form.checkValidity()) {
        showAlert('loginAlert', 'Veuillez remplir tous les champs.', 'error');
        return;
    }
    
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Afficher l'état de chargement
    submitBtn.classList.add('btn-loading');
    
    try {
        const response = await fetch('/auth/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showAlert('loginAlert', 'Connexion réussie !', 'success');
            
            // Stocker le token et les infos utilisateur
            if (result.token) {
                localStorage.setItem('auth_token', result.token);
            }
            if (result.user) {
                localStorage.setItem('user', JSON.stringify(result.user));
            }
            
            // Mettre à jour l'interface
            updateUIForLoggedInUser(result.user);
            
            // Fermer le modal après 1.5 secondes
            setTimeout(() => {
                const loginModal = bootstrap.Modal.getInstance(document.getElementById('loginModal'));
                if (loginModal) loginModal.hide();
                
                // Rediriger vers le dashboard si spécifié
                if (result.redirect) {
                    window.location.href = result.redirect;
                }
            }, 1500);
        } else {
            showAlert('loginAlert', result.message || 'Email ou mot de passe incorrect.', 'error');
            submitBtn.classList.remove('btn-loading');
        }
    } catch (error) {
        console.error('Login error:', error);
        showAlert('loginAlert', 'Erreur de connexion. Veuillez réessayer.', 'error');
        submitBtn.classList.remove('btn-loading');
    }
}

// ========== INITIALISATION ==========

document.addEventListener('DOMContentLoaded', function() {
    console.log("DOM chargé - initialisation");
    
    // 1. Vérifier l'état d'authentification au chargement
    checkAuthStatus();
    
    // 2. Smooth scroll
    initSmoothScroll();
    
    // 3. Gestion des tabs d'authentification
    const authTabs = document.querySelectorAll('#authTabs button');
    authTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            clearAlerts();
            const registerForm = document.getElementById('registerForm');
            if (registerForm) {
                registerForm.reset();
                document.querySelectorAll('.form-step').forEach(step => step.classList.remove('active'));
                const step1 = document.getElementById('step1');
                if (step1) step1.classList.add('active');
                currentStep = 1;
            }
        });
    });
    
    // 4. Formulaire de connexion
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', handleLogin);
    }
    
    // 5. Formulaire d'inscription
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', handleRegister);
    }
    
    // 6. Configuration du carrousel
    const heroCarousel = document.getElementById('heroCarousel');
    if (heroCarousel) {
        const carousel = new bootstrap.Carousel(heroCarousel, {
            interval: 5000,
            pause: 'hover',
            wrap: true,
            touch: true
        });
    }
    
    // 7. Réinitialiser les modals quand ils s'ouvrent
    const loginModal = document.getElementById('loginModal');
    if (loginModal) {
        loginModal.addEventListener('show.bs.modal', function() {
            clearAlerts();
        });
    }
});

// Smooth scroll pour les ancres
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

        // ========== FONCTIONS POUR LES SERVICES ==========

        function soumettreFormulaire(type) {
            const formulaire = document.getElementById(`form${type.charAt(0).toUpperCase() + type.slice(1)}`);
            const spinner = document.getElementById(`spinner-${type}`);
            const submitBtn = event.target;
            
            if (!formulaire) {
                alert('Formulaire non trouvé');
                return;
            }
            
            if (formulaire.checkValidity()) {
                // Afficher le spinner et désactiver le bouton
                if (spinner) spinner.style.display = 'inline-block';
                submitBtn.disabled = true;
                
                // Récupérer les données du formulaire
                const formData = new FormData(formulaire);
                
                // Simuler l'envoi (à remplacer par un appel API réel)
                setTimeout(() => {
                    // Cacher le spinner et réactiver le bouton
                    if (spinner) spinner.style.display = 'none';
                    submitBtn.disabled = false;
                    
                    alert('Votre demande a été envoyée avec succès !');
                    
                    // Fermer le modal
                    const modalElement = document.getElementById(`modal${type.charAt(0).toUpperCase() + type.slice(1)}`);
                    if (modalElement) {
                        const modal = bootstrap.Modal.getInstance(modalElement);
                        if (modal) modal.hide();
                    }
                    
                    // Réinitialiser le formulaire
                    formulaire.reset();
                }, 1500);
            } else {
                alert('Veuillez remplir tous les champs obligatoires (*)');
            }
        }
    </script>

</html>
</body>
