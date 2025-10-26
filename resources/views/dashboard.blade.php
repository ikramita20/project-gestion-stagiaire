<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Stagiaires | BCS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
            margin: 0;
            padding: 0;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
        }

        .sidebar {
            width: 100%;
            background: white;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
            padding: 0.5rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo-container {
            padding: 0.5rem;
            text-align: center;
        }

        .logo {
            height: 40px;
        }

        .nav-menu {
            display: flex;
            flex-direction: row;
            overflow-x: auto;
            padding: 0 0.5rem;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
        }

        .nav-item {
            padding: 0.5rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--dark);
            text-decoration: none;
            transition: all 0.2s;
            border-bottom: 3px solid transparent;
        }

        .nav-item:hover {
            background: var(--gray-light);
        }

        .nav-item.active {
            background: rgba(94, 59, 118, 0.1);
            color: var(--primary);
            border-left: none;
            border-bottom: 3px solid var(--primary);
        }

        .main-content {
            flex: 1;
            padding: 1rem;
        }

        .topbar {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .page-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--dark);
            margin: 0;
        }

        .user-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            gap: 0.5rem;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--gray-light);
        }

        .logout-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.5rem;
            border-radius: 6px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .logout-btn:hover {
            background: var(--primary-light);
        }

        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .action-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .search-container {
            position: relative;
            flex-grow: 1;
            min-width: 150px;
        }

        .search-input {
            width: 100%;
            padding: 0.5rem 0.5rem 0.5rem 2rem;
            border: 1px solid var(--gray);
            border-radius: 6px;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .search-input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 2px rgba(94, 59, 118, 0.2);
        }

        .search-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            font-size: 0.9rem;
        }

        .add-btn {
            background: var(--secondary);
            color: var(--dark);
            padding: 0.5rem;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            transition: all 0.2s;
            min-width: 40px;
            justify-content: center;
        }

        .add-btn:hover {
            background: #FFD54F;
        }

        .add-btn span {
            display: none;
        }

        .add-btn::after {
            content: "+";
            font-size: 1.1rem;
        }

        .table-container {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .data-table th {
            background: var(--primary);
            color: white;
            padding: 0.75rem;
            text-align: left;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .data-table td {
            padding: 0.75rem;
            border-bottom: 1px solid var(--gray-light);
            font-size: 0.9rem;
        }

        .data-table tr:hover {
            background: rgba(94, 59, 118, 0.03);
        }

        .action-btn {
            padding: 0.5rem;
            border-radius: 4px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            cursor: pointer;
            border: none;
            background: rgba(94, 59, 118, 0.1);
            color: var(--primary);
            transition: all 0.2s;
            min-width: 40px;
            justify-content: center;
        }

        .action-btn:hover {
            background: rgba(94, 59, 118, 0.2);
        }

        .desktop-text {
            display: none;
        }

        .alert {
            position: fixed;
            top: 1rem;
            right: 1rem;
            left: 1rem;
            padding: 0.75rem 1rem;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideIn 0.3s, fadeOut 0.3s 2.5s forwards;
        }

        .alert-success {
            background: var(--success);
            color: white;
        }

        .alert-error {
            background: var(--error);
            color: white;
        }

        @keyframes slideIn {
            from { transform: translateY(-100%); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes fadeOut {
            to { opacity: 0; visibility: hidden; }
        }

        @media (min-width: 769px) {
            .dashboard-container {
                flex-direction: row;
            }
            
            .sidebar {
                width: 220px;
                padding: 2rem 0;
                position: static;
            }
            
            .nav-menu {
                flex-direction: column;
                overflow-x: visible;
                padding: 0;
            }
            
            .nav-item {
                padding: 0.75rem 1.5rem;
                border-bottom: none;
                border-left: 3px solid transparent;
            }
            
            .nav-item.active {
                border-left: 3px solid var(--primary);
                border-bottom: none;
            }
            
            .logo-container {
                padding: 0 1.5rem 2rem;
            }
            
            .logo {
                height: 50px;
            }
            
            .main-content {
                padding: 2rem;
            }
            
            .topbar {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 2rem;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
            
            .user-info {
                width: auto;
                justify-content: flex-end;
                gap: 1rem;
            }
            
            .user-avatar {
                width: 40px;
                height: 40px;
            }
            
            .logout-btn {
                padding: 0.5rem 1rem;
            }
            
            .card {
                padding: 1.5rem;
                border-radius: 10px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            }
            
            .action-bar {
                gap: 1rem;
                margin-bottom: 1.5rem;
            }
            
            .search-container {
                max-width: 400px;
            }
            
            .search-input {
                padding: 0.75rem 1rem 0.75rem 2.5rem;
            }
            
            .search-icon {
                left: 1rem;
            }
            
            .add-btn {
                padding: 0.75rem 1.25rem;
            }
            
            .add-btn span {
                display: inline;
            }
            
            .add-btn::after {
                display: none;
            }
            
            .data-table th {
                padding: 1rem;
            }
            
            .data-table td {
                padding: 1rem;
            }
            
            .desktop-text {
                display: inline;
            }
            
            .alert {
                right: 1.5rem;
                left: auto;
                padding: 1rem 1.5rem;
            }
        }

        @media (max-width: 600px) {
            .data-table {
                display: block;
            }
            
            .data-table thead {
                display: none;
            }
            
            .data-table tbody, .data-table tr, .data-table td {
                display: block;
            }
            
            .data-table tr {
                margin-bottom: 1rem;
                border: 1px solid var(--gray-light);
                border-radius: 6px;
                overflow: hidden;
            }
            
            .data-table td {
                padding: 0.75rem;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            
            .data-table td:before {
                content: attr(data-label);
                font-weight: 600;
                margin-right: 1rem;
                color: var(--primary);
            }
            
            .data-table td:last-child {
                border-bottom: none;
            }
            
            .action-btn {
                width: 100%;
                margin-bottom: 0.25rem;
            }
            
            .action-btn:last-child {
                margin-bottom: 0;
            }
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="logo-container">
                <img src="{{ asset('images/logobcs.jpg') }}" alt="BCS" class="logo">
            </div>
            
            <nav class="nav-menu">
                <a href="#" class="nav-item active">
                    <i class="fas fa-users"></i> Stagiaires
                </a>
                <a href="{{ route('profile') }}" class="nav-item">
                    <i class="fas fa-user"></i> Profil
                </a>
            </nav>
        </aside>

        <main class="main-content">
            <div class="topbar">
                <h1 class="page-title">Gestion des Stagiaires</h1>
                
                <div class="user-info">
                    <span>Administrateur</span>
                    <a href="{{ route('profile') }}">
                        <img src="{{ asset('images/profile_icon.png') }}" alt="Profil" class="user-avatar">
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                    <button class="logout-btn" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </button>
                </div>
            </div>

            <div class="card">
                <div class="action-bar">
                    <div class="search-container">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" id="searchInput" class="search-input" placeholder="Rechercher par CIN...">
                    </div>
                    
                    <a href="{{ route('stagiaire.create') }}" class="add-btn">
                        <i class="fas fa-plus"></i> Ajouter Stagiaire
                    </a>
                </div>

                @foreach (['success', 'error', 'delete_success', 'update_success'] as $msg)
                    @if(session($msg))
                        <div class="alert alert-{{ $msg == 'error' ? 'error' : 'success' }}">
                            <i class="fas {{ $msg == 'error' ? 'fa-exclamation-circle' : 'fa-check-circle' }}"></i>
                            {{ session($msg) }}
                        </div>
                    @endif
                @endforeach

                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>CIN</th>
                                <th>Nom Complet</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="stagiairesTableBody">
                            @foreach($stagiaires as $stagiaire)
                                @include('stagiaire._row', ['stagiaire' => $stagiaire])
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        $(document).ready(function() {
    $('#searchInput').on('input', function() {
        const searchTerm = $(this).val().toLowerCase();
        $('tbody tr').each(function() {
            const cin = $(this).find('td:first').text().toLowerCase();
            if (cin.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });
});
    </script>
</body>
</html>