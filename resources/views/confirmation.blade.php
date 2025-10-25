@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-lg border-0">
                <div class="card-body text-center p-5">
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h3 class="text-success">Paiement Réussi !</h3>
                            <p class="lead">{{ session('success') }}</p>
                        </div>
                    @elseif(session('info'))
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle fa-3x text-info mb-3"></i>
                            <h3 class="text-info">Paiement en Attente</h3>
                            <p class="lead">{{ session('info') }}</p>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                            <h3 class="text-warning">Statut Inconnu</h3>
                            <p class="lead">Nous n'avons pas pu vérifier le statut de votre paiement.</p>
                        </div>
                    @endif

                    @if(session('transaction_id'))
                        <div class="mb-4">
                            <strong>ID de transaction :</strong> 
                            <span class="badge bg-primary">{{ session('transaction_id') }}</span>
                        </div>
                    @endif

                    @if(session('montant'))
                        <div class="mb-4">
                            <strong>Montant payé :</strong> 
                            <span class="h5 text-success">{{ session('montant') }}</span>
                        </div>
                    @endif

                    <div class="mt-4">
                        <p>Vous recevrez un email de confirmation dans les prochaines minutes.</p>
                        <p>Pour toute question, contactez-nous à <strong>noreviasarl@gmail.com</strong></p>
                    </div>

                    <div class="mt-5">
                        <a href="{{ route('home') }}" class="btn btn-primary me-3">
                            <i class="fas fa-home me-2"></i>Retour à l'accueil
                        </a>
                        <a href="/inscription" class="btn btn-outline-primary">
                            <i class="fas fa-plus me-2"></i>Nouvelle inscription
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection