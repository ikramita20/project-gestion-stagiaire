<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Stagiaire | BCS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #5E3B76;
            --primary-light: #8A4E93;
            --secondary: #FFC107;
            --dark: #2D3748;
            --light: #F7FAFC;
            --gray-light: #EDF2F7;
            --gray: #CBD5E0;
            --success: #48BB78;
            --error: #E53E3E;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: white;
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 2rem;
        }

        .form-container {
            max-width: 900px;
            width: 100%;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 2.5rem;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .form-header h2 {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: var(--gray);
        }

        .form-label {
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            padding: 0.75rem 1rem;
            border: 1px solid var(--gray-light);
            border-radius: 8px;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(94, 59, 118, 0.15);
        }

        .btn-submit {
            background: var(--primary);
            color: white;
            padding: 0.75rem;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            width: 100%;
            transition: all 0.3s;
        }

        .btn-submit:hover {
            background: var(--primary-light);
            transform: translateY(-2px);
        }

        .btn-back {
            background: white;
            color: var(--primary);
            border: 1px solid var(--primary);
            padding: 0.75rem;
            border-radius: 8px;
            font-weight: 500;
            width: 100%;
            transition: all 0.3s;
            margin-top: 1rem;
            text-align: center;
            display: block;
            text-decoration: none;
        }

        .btn-back:hover {
            background: var(--light);
            color: var(--primary-light);
            border-color: var(--primary-light);
        }

        .radio-group {
            display: flex;
            gap: 1.5rem;
            margin: 1.5rem 0;
            align-items: center;
        }

        .form-check-input {
            width: 1.2em;
            height: 1.2em;
            margin-right: 0.5rem;
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .form-check-label {
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            top: 50%;
            left: 1rem;
            transform: translateY(-50%);
            color: var(--gray);
        }

        .input-icon input {
            padding-left: 2.5rem;
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }
            
            .form-container {
                padding: 1.5rem;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>

<body>
    <div class="form-container">
        <div class="form-header">
            <h2><i class="fas fa-user-plus me-2"></i>Ajouter un Stagiaire</h2>
            <p>Remplissez le formulaire pour enregistrer un nouveau stagiaire</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('stagiaire.store') }}" method="POST">
            @csrf

            <!-- Section informations de base -->
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                    <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror" 
                           placeholder="Entrez le nom" value="{{ old('nom') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="prenom" class="form-label">Prénom <span class="text-danger">*</span></label>
                    <input type="text" name="prenom" id="prenom" class="form-control @error('prenom') is-invalid @enderror" 
                           placeholder="Entrez le prénom" value="{{ old('prenom') }}" required>
                </div>
            </div>

            <!-- Section dates importantes -->
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="dt_insc" class="form-label">Date d'inscription <span class="text-danger">*</span></label>
                    <input type="date" name="date_inscription" id="dt_insc" 
                           class="form-control @error('date_inscription') is-invalid @enderror" 
                           value="{{ old('date_inscription') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="dt_nai" class="form-label">Date de naissance <span class="text-danger">*</span></label>
                    <input type="date" name="date_naissance" id="dt_nai" 
                           class="form-control @error('date_naissance') is-invalid @enderror" 
                           value="{{ old('date_naissance') }}" required>
                </div>
            </div>

            <!-- Section informations de contact -->
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="cin" class="form-label">CIN <span class="text-danger">*</span></label>
                    <div class="input-icon">
                        <i class="fas fa-id-card"></i>
                        <input type="text" name="cin" id="cin" 
                               class="form-control @error('cin') is-invalid @enderror" 
                               placeholder="Entrez le CIN" value="{{ old('cin') }}" required>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="telephone" class="form-label">Téléphone <span class="text-danger">*</span></label>
                    <div class="input-icon">
                        <i class="fas fa-phone"></i>
                        <input type="text" name="num_tel" id="telephone" 
                               class="form-control @error('num_tel') is-invalid @enderror" 
                               placeholder="Entrez le numéro" value="{{ old('num_tel') }}" required>
                    </div>
                </div>
            </div>

            <!-- Section filière -->
            <div class="mb-4">
                <label for="filiere" class="form-label">Filière <span class="text-danger">*</span></label>
                <select name="filiere" id="filiere" class="form-select @error('filiere') is-invalid @enderror" required>
                    <option value="">Sélectionnez la filière</option>
                    <option value="Développement Informatique" {{ old('filiere') == 'Développement Informatique' ? 'selected' : '' }}>Développement Informatique</option>
                    <option value="Gestion des Entreprises" {{ old('filiere') == 'Gestion des Entreprises' ? 'selected' : '' }}>Gestion des Entreprises</option>
                    <option value="Commerce International" {{ old('filiere') == 'Commerce International' ? 'selected' : '' }}>Commerce International</option>
                </select>
            </div>

            <!-- Section dates optionnelles -->
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="dt_de" class="form-label">Date de départ</label>
                    <input type="date" name="date_depart" id="dt_de" 
                           class="form-control @error('date_depart') is-invalid @enderror" 
                           value="{{ old('date_depart') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="dt_fin" class="form-label">Date de fin</label>
                    <input type="date" name="date_fin" id="dt_fin" 
                           class="form-control @error('date_fin') is-invalid @enderror" 
                           value="{{ old('date_fin') }}">
                </div>
            </div>

            <!-- Section informations supplémentaires -->
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="annee_scolaire" class="form-label">Année scolaire</label>
                    <input type="number" name="annee" id="annee_scolaire" 
                           class="form-control @error('annee') is-invalid @enderror" 
                           placeholder="Entrez l'année" value="{{ old('annee') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="note_deplome" class="form-label">Note de diplôme</label>
                    <input type="number" step="0.01" name="note_deplome" id="note_deplome" 
                           class="form-control @error('note_deplome') is-invalid @enderror" 
                           placeholder="Entrez la note (0-20)" value="{{ old('note_deplome') }}">
                </div>
            </div>

            <!-- Section statut -->
            <div class="mb-4">
                <label class="form-label">Statut</label>
                <div class="radio-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="statut" id="statut_admis" 
                               value="admis" {{ old('statut') == 'admis' ? 'checked' : '' }}>
                        <label class="form-check-label" for="statut_admis">
                            Admis
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="statut" id="statut_non_admis" 
                               value="non admis" {{ old('statut') == 'non admis' ? 'checked' : '' }}>
                        <label class="form-check-label" for="statut_non_admis">
                            Non admis
                        </label>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-submit">
                <i class="fas fa-save me-2"></i> Enregistrer
            </button>
            <a href="{{ route('dashboard') }}" class="btn-back">
                <i class="fas fa-arrow-left me-2"></i> Retour au dashboard
            </a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

