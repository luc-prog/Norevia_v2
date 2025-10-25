<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NOREVIA - Formations Professionnelles</title>
    
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, #34495e 100%);
            color: white;
            padding: 120px 0 80px;
        }
        
        .service-card {
            transition: transform 0.3s ease;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-radius: 15px;
            overflow: hidden;
        }
        
        .service-card:hover {
            transform: translateY(-10px);
        }
        
        .price-tag {
            background: var(--accent-color);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
        }
        
        .duration-badge {
            background: var(--secondary-color);
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
        }
        
        .footer {
            background: var(--primary-color);
            color: white;
            padding: 60px 0 20px;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: var(--secondary-color);
        }
        
        .btn-primary {
            background: var(--secondary-color);
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }
        
        .btn-outline-primary {
            border: 2px solid var(--secondary-color);
            color: var(--secondary-color);
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 600;
        }
        
        .btn-outline-primary:hover {
            background: var(--secondary-color);
            color: white;
        }
        
        .section-title {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 3rem;
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--secondary-color), #2980b9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .feature-icon i {
            font-size: 2rem;
            color: white;
        }
        
        .contact-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
        
        .privacy-section {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 40px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
            <img src="/images/logo_norevia.png" alt="NOREVIA" class="me-2" style="height: 55px;">                NOREVIA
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
                      <li class="nav-item">
        <a class="nav-link fw-semibold" href="/inscription">S'inscrire</a>
    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#privacy">Privacy</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#contact">Contact</a>
                    </li>
                </ul>
                <div class="navbar-nav">
                    <a class="btn btn-primary" href="#contact">
                        <i class="fas fa-comments me-2"></i>Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Section Hero -->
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

<style>
.hero-section {
    position: relative;
    overflow: hidden;
}

.carousel-item {
    height: 100vh;
    min-height: 600px;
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
        rgba(44, 62, 80, 0.85) 0%, 
        rgba(52, 73, 94, 0.8) 50%,
        rgba(44, 62, 80, 0.7) 100%);
    z-index: 1;
}

.hero-slide .container {
    position: relative;
    z-index: 2;
}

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
    background-color: #3498db;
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
}
</style>

<script>
// Configuration du carrousel
document.addEventListener('DOMContentLoaded', function() {
    const carousel = new bootstrap.Carousel('#heroCarousel', {
        interval: 5000, // Change toutes les 5 secondes
        pause: 'hover', // Pause au survol
        wrap: true, // Boucle infinie
        touch: true // Support tactile
    });
    
    // Animation personnalisée pour chaque slide
    carousel._element.addEventListener('slide.bs.carousel', function(e) {
        const nextSlide = e.relatedTarget;
        const items = nextSlide.querySelectorAll('h1, p, .btn');
        
        items.forEach((item, index) => {
            item.style.animationDelay = `${index * 0.2}s`;
        });
    });
});
</script>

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
                            <span class="duration-badge">2 semaines</span>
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
                            <span class="price-tag">249€</span>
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

    <!-- Section Services -->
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
                        <li><a href="#privacy" class="text-light text-decoration-none">Privacy</a></li>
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
    </script>
</body>
</html>