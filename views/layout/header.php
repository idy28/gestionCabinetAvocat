<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Gestion Cabinet Avocat') ?> - <?= APP_NAME ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.0/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --primary-color: #1e3a5f;
            --secondary-color: #2c5282;
            --accent-color: #f59e0b;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 1.3rem;
        }

        .sidebar {
            min-height: calc(100vh - 56px);
            background: white;
            box-shadow: 2px 0 4px rgba(0, 0, 0, 0.05);
        }

        .sidebar .nav-link {
            color: #495057;
            padding: 0.75rem 1rem;
            border-radius: 0.375rem;
            margin: 0.25rem 0.5rem;
            transition: all 0.2s;
        }

        .sidebar .nav-link:hover {
            background-color: #e9ecef;
            color: var(--primary-color);
        }

        .sidebar .nav-link.active {
            background-color: var(--primary-color);
            color: white;
        }

        .card {
            border: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            font-weight: 600;
            border-radius: 0.5rem 0.5rem 0 0 !important;
        }

        .stat-card {
            background: white;
            border-radius: 0.5rem;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .stat-card .stat-icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }

        .stat-card .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .table {
            background: white;
        }

        .table thead {
            background-color: var(--primary-color);
            color: white;
        }

        .badge {
            padding: 0.5em 0.75em;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= url('/') ?>">
                <i class="bi bi-briefcase-fill me-2"></i><?= APP_NAME ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>
                            <?= e(Session::get('user_prenom') . ' ' . Session::get('user_nom')) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= url('logs') ?>"><i
                                        class="bi bi-clock-history me-2"></i>Journal des activités</a></li>
                            <?php if (Auth::isAdmin()): ?>
                                <li><a class="dropdown-item" href="<?= url('users') ?>"><i
                                            class="bi bi-people me-2"></i>Utilisateurs</a></li>
                            <?php endif; ?>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="<?= url('logout') ?>"><i
                                        class="bi bi-box-arrow-right me-2"></i>Déconnexion</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0">
                <nav class="nav flex-column mt-3">
                    <?php
                    $currentRoute = $_GET['route'] ?? '';
                    if (empty($currentRoute)) {
                        $uri = $_SERVER['REQUEST_URI'] ?? '/';
                        $uri = strtok($uri, '?');
                        $currentRoute = trim($uri, '/');
                        if (empty($currentRoute) || $currentRoute === 'index.php') {
                            $currentRoute = '';
                        }
                    }
                    ?>
                    <a class="nav-link <?= $currentRoute === '' ? 'active' : '' ?>" href="<?= url('/') ?>">
                        <i class="bi bi-speedometer2 me-2"></i>Tableau de bord
                    </a>
                    <a class="nav-link <?= $currentRoute === 'clients' ? 'active' : '' ?>" href="<?= url('clients') ?>">
                        <i class="bi bi-people me-2"></i>Clients
                    </a>
                    <a class="nav-link <?= $currentRoute === 'dossiers' ? 'active' : '' ?>"
                        href="<?= url('dossiers') ?>">
                        <i class="bi bi-folder me-2"></i>Dossiers
                    </a>
                    <a class="nav-link <?= $currentRoute === 'audiences' ? 'active' : '' ?>"
                        href="<?= url('audiences') ?>">
                        <i class="bi bi-calendar-event me-2"></i>Audiences
                    </a>
                    <a class="nav-link <?= $currentRoute === 'factures' ? 'active' : '' ?>"
                        href="<?= url('factures') ?>">
                        <i class="bi bi-receipt me-2"></i>Factures
                    </a>
                    <?php if (Auth::isAdmin()): ?>
                        <a class="nav-link <?= $currentRoute === 'users' ? 'active' : '' ?>" href="<?= url('users') ?>">
                            <i class="bi bi-person-gear me-2"></i>Utilisateurs
                        </a>
                    <?php endif; ?>
                    <a class="nav-link <?= $currentRoute === 'journal' ? 'active' : '' ?>" href="<?= url('journal') ?>">
                        <i class="bi bi-journal-text me-2"></i>Journal
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <?php
                $flash = getFlash();
                if ($flash):
                    ?>
                    <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : ($flash['type'] === 'danger' ? 'danger' : 'info') ?> alert-dismissible fade show"
                        role="alert">
                        <?= e($flash['message']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>