@extends('layouts.app')

@section('title', 'Détails du Stagiaire')

@section('content')
<style>
    body {
        background-color: white;
    }
    .btn-show, .badge.bg-primary {
        background-color: #5E3B76;
        border-color: #5E3B76;
        color: white;
    }
    .btn-show:hover {
        background-color: #4a2d5e;
        border-color: #4a2d5e;
        color: white;
    }
    .text-show {
        color: #5E3B76;
    }
    .card-header {
        border-bottom: 1px solid rgba(94, 59, 118, 0.1);
    }
    .btn-delete {
        color: #000000;
    }
    .alert-success {
        background-color: rgb(223, 255, 223);
        border-color: rgba(94, 59, 118, 0.2);
    }
    .badge_j {
        color: green;
        border-color: green;
    }
    .badge_nj {
        color: red;
        border-color: red;
    }
</style>

<div class="container py-4" style="background-color: white;">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show auto-dismiss">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show auto-dismiss">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h1 class="h3 font-weight-bold text-show">
                <i class="fas fa-user-graduate mr-2"></i> Détails du Stagiaire
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Détails stagiaire</li>
                </ol>
            </nav>
        </div>
        
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left mr-1"></i> Retour
            </a>
            <a href="{{ route('stagiaire.edit', $stagiaire->id) }}" class="btn btn-show">
                <i class="fas fa-edit mr-1"></i> Modifier
            </a>
            <form action="{{ route('stagiaire.delete', $stagiaire->id) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce stagiaire ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash-alt mr-1"></i> Supprimer
                </button>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h3 class="h5 mb-0 text-dark">
                        <i class="fas fa-info-circle mr-2"></i> Informations Personnelles
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <p class="mb-1 text-muted small">Nom complet</p>
                                <p class="font-weight-bold">{{ $stagiaire->prenom }} {{ $stagiaire->nom }}</p>
                            </div>
                            
                            <div class="mb-3">
                                <p class="mb-1 text-muted small">CIN</p>
                                <p class="font-weight-bold">{{ $stagiaire->cin }}</p>
                            </div>
                
                            <div class="mb-3">
                                <p class="mb-1 text-muted small">Téléphone</p>
                                <p class="font-weight-bold">{{ $stagiaire->num_tel }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <p class="mb-1 text-muted small">Date de naissance</p>
                                <p class="font-weight-bold">
                                    @if($stagiaire->date_naissance)
                                        {{ $stagiaire->date_naissance->format('d/m/Y') }}
                                    @else
                                        Non définie
                                    @endif
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <p class="mb-1 text-muted small">Filière</p>
                                <p class="font-weight-bold">{{ $stagiaire->filiere }}</p>
                            </div>
                
                            <div class="mb-3">
                                <p class="mb-1 text-muted small">Année scolaire</p>
                                <p class="font-weight-bold">{{ $stagiaire->annee }}</p>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <p class="mb-1 text-muted small">Date d'inscription</p>
                                <p class="font-weight-bold">
                                    @if($stagiaire->date_inscription)
                                        {{ $stagiaire->date_inscription->format('d/m/Y') }}
                                    @else
                                        Non définie
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <p class="mb-1 text-muted small">Période de stage</p>
                                <p class="font-weight-bold">
                                    {{ $stagiaire->date_depart_formatted }} - 
                                    {{ $stagiaire->date_fin_formatted }}
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                            <div class="mb-3">
                                <p class="mb-1 text-muted small">note_deplome</p>
                                <p class="font-weight-bold">
                                    @if($stagiaire->note_deplome)
                                        {{$stagiaire->note_deplome}}
                                    @else
                                        Non définie
                                    @endif
                                </p>
                            </div>
                            </div>
                            <div class="col-md-6">
                            <div class="mb-3">
                                <p class="mb-1 text-muted small">Statut</p>
                                <p class="font-weight-bold">
                                    {{ $stagiaire->statut_formatted }}
                                </p>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h3 class="h5 mb-0 text-dark">
                        <i class="fas fa-calendar-times mr-2"></i> Absences
                    </h3>
                    <button class="btn btn-sm btn-show" data-bs-toggle="modal" data-bs-target="#absenceModal">
                        <i class="fas fa-plus"></i> Ajouter
                    </button>
                </div>
                <div class="card-body">
                    @if($stagiaire->absences->isEmpty())
                        <p class="text-muted">Aucune absence enregistrée</p>
                    @else
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Statut</th>
                                    <th>Motif</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stagiaire->absences as $absence)
                                <tr>
                                    <td>{{ $absence->date->format('d/m/Y') }}</td>
                                    <td>
                                        @if($absence->justified)
                                            <span class="badge_j">Justifiée</span>
                                        @else
                                            <span class="badge_nj">Non justifiée</span>
                                        @endif
                                    </td>
                                    <td>{{ $absence->reason ?? '-' }}</td>
                                    <td class="action-buttons">
                                        <form action="{{ route('absence.delete', $absence->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-delete" 
                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette absence ?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h3 class="h5 mb-0 text-dark">
                        <i class="fas fa-money-bill-wave mr-2"></i> Paiements 
                    </h3>
                    <button class="btn btn-sm btn-show" data-bs-toggle="modal" data-bs-target="#paymentModal">
                        <i class="fas fa-plus"></i> Ajouter
                    </button>
                </div>
                <div class="card-body">
                    @if($stagiaire->payments->isEmpty())
                        <p class="text-muted">Aucun paiement enregistré</p>
                    @else
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Montant</th>
                                    <th>Méthode</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stagiaire->payments as $payment)
                                <tr>
                                    <td>{{ $payment->date->format('d/m/Y') }}</td>
                                    <td>{{ number_format($payment->amount, 2) }} DH</td>
                                    <td>{{ $payment->method }}</td>
                                    <td class="action-buttons">
                                        <form action="{{ route('payment.delete', $payment->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-delete" 
                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce paiement ?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                
                        <div class="mt-3 font-weight-bold">
                            Total payé: {{ number_format($stagiaire->payments->sum('amount'), 2) }} DH
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Absence -->
<div class="modal fade" id="absenceModal" tabindex="-1" aria-labelledby="absenceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-primary" id="absenceModalLabel">Nouvelle Absence</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('absence.store', $stagiaire->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="absenceDate" class="form-label">Date *</label>
                        <input type="date" class="form-control" id="absenceDate" name="date" required>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="justified" name="justified" value="1">
                            <label class="form-check-label" for="justified">Justifiée</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="reason" class="form-label">Motif (optionnel)</label>
                        <textarea class="form-control" id="reason" name="reason" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-show">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Paiement -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-primary" id="paymentModalLabel">Nouveau Paiement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('payment.store', $stagiaire->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="paymentDate" class="form-label">Date</label>
                        <input type="date" class="form-control" id="paymentDate" name="date" required>
                    </div>
                    <div class="mb-3">
                        <label for="paymentAmount" class="form-label">Montant (DH)</label>
                        <input type="number" step="0.01" class="form-control" id="paymentAmount" name="amount" required>
                    </div>
                    <div class="mb-3">
                        <label for="paymentMethod" class="form-label">Méthode de paiement</label>
                        <select class="form-control" id="paymentMethod" name="method" required>
                            <option value="cash">cash</option>
                            <option value="Chèque">Chèque</option>
                            <option value="Virement">Virement</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-show">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.auto-dismiss');
    
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 2000);
    });
});
</script>
@endpush

@endsection