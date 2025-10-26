<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Profil | BCS</title>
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
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light);
            min-height: 100vh;
            padding: 2rem;
        }

        .profile-container {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 2.5rem;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
        }

        .profile-header::after {
            content: '';
            position: absolute;
            bottom: -1rem;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: var(--primary);
            border-radius: 3px;
        }

        .profile-title {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 0.5rem;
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
        }

        .logo {
            height: 60px;
            margin-bottom: 1.5rem;
        }

        .user-info {
            text-align: center;
            margin-bottom: 1.5rem;
            font-weight: 500;
            color: var(--primary);
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <div class="text-center">
            <img src="{{ asset('images/logobcs.jpg') }}" alt="Logo BCS" class="logo">
        </div>

        <div class="user-info">
            <i class="fas fa-user-circle me-2"></i>{{ Auth::user()->name }}
        </div>

        <div class="profile-header">
            <h3 class="profile-title"><i class="fas fa-user-edit me-2"></i>Modifier votre profil</h3>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nom d'utilisateur</label>
                <input type="text" name="name" id="name" class="form-control" 
                       value="{{ old('name', Auth::user()->name) }}" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Nouveau mot de passe</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-submit">
                <i class="fas fa-save me-2"></i> Enregistrer
            </button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>