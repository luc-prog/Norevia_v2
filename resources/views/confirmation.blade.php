<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation d'inscription - NOREVIA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5 text-center">
                        <div class="mb-4">
                            <i class="fas fa-check-circle text-success fa-5x mb-3"></i>
                            <h1 class="h2 fw-bold text-success">Inscription Confirmée !</h1>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success">
                                <h4 class="alert-heading">Félicitations {{ session('prenom') }} !</h4>
                                <p class="mb-0">{{ session('success') }}</p>
                            </div>
                        @endif

                        <div class="row text-start mb-4">
                            <div class="col-md-8 mx-auto">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h5 class="card-title">Récapitulatif de votre inscription</h5>
                                        <p><strong>Formation :</strong> {{ session('formation', 'Programmation Web & Mobile') }}</p>
                                        <p><strong>Statut :</strong> <span class="badge bg-warning">En attente de confirmation</span></p>
                                        <p><strong>Prochaine étape :</strong> Notre équipe vous contactera dans les 24h pour finaliser votre inscription.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <h6><i class="fas fa-envelope me-2"></i>Vérifiez votre email</h6>
                            <p class="mb-0">Un email de confirmation vous a été envoyé avec tous les détails de votre inscription.</p>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-center mt-4">
                            <a href="/home" class="btn btn-primary btn-lg">
                                <i class="fas fa-home me-2"></i>Retour à l'accueil
                            </a>
                            <a href="#contact" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-phone me-2"></i>Nous contacter
                            </a>
                        </div>

                        <hr class="my-4">

                        <div class="text-muted small">
                            <p class="mb-1"><i class="fas fa-clock me-2"></i>Délai de traitement : 24 heures maximum</p>
                            <p class="mb-0"><i class="fas fa-phone me-2"></i>Contact : +243 890 326 858</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>