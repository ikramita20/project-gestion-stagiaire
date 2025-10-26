<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Application de gestion des stagiaires">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <title>@yield('title', 'Gestion Stagiaires - BCS')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #5E3B76;
            --primary-light: #8A4E93;
            --secondary: #FFC107;
            --dark: #2D3748;
            --light: #F7FAFC;
            --gray: #E2E8F0;
            --white: #FFFFFF;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
        }

        .navbar {
            padding: 0.75rem 2rem;
            background: var(--white);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo img {
            height: 50px;
            transition: transform 0.3s ease;
        }

        .logo:hover img {
            transform: scale(1.05);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--gray);
            transition: all 0.3s ease;
        }

        .user-avatar:hover {
            border-color: var(--primary);
        }

        .username {
            font-weight: 500;
            color: var(--dark);
        }

        .logout-btn {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: var(--white);
            border: none;
            padding: 0.5rem 1.25rem;
            border-radius: 8px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(94, 59, 118, 0.2);
        }

        .main-container {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 0.75rem 1rem;
            }

            .user-info {
                gap: 1rem;
            }

            .username {
                display: none;
            }

            .logout-btn span {
                display: none;
            }

            .logout-btn::after {
                content: "↩️";
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <nav class="navbar">
        <div class="logo">
            <a href="{{ route('dashboard') }}">
                <img src="{{ asset('images/logobcs.jpg') }}" alt="Logo BCS">
            </a>
        </div>

        <div class="user-info">
            <a href="{{ route('profile') }}" class="text-decoration-none">
                <img src="{{ asset('images/profile_icon.png') }}" alt="Profil" class="user-avatar">
            </a>
            <span class="username">Admin</span>
            <a href="{{ route('logout') }}" class="logout-btn text-decoration-none"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i>
                <span>Déconnexion</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </nav>

    <main class="main-container">
        @yield('content')
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>

</html>