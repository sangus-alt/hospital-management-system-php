<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - ' : '' ?>Système de Gestion Hospitalière</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="/assets/css/style.css" rel="stylesheet">
    
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            border-radius: 8px;
            margin: 2px 0;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
        }
        .main-content {
            background: #f8f9fa;
            min-height: 100vh;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 8px;
        }
        .table th {
            background: #f8f9fa;
            border-top: none;
            color: #495057;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h4 class="text-white">
                            <i class="fas fa-hospital-alt"></i>
                            SGH
                        </h4>
                        <small class="text-white-50">Système de Gestion Hospitalière</small>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link <?= $currentModule === 'dashboard' ? 'active' : '' ?>" href="/dashboard">
                                <i class="fas fa-tachometer-alt me-2"></i>
                                Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentModule === 'patients' ? 'active' : '' ?>" href="/patients">
                                <i class="fas fa-user-injured me-2"></i>
                                Patients
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentModule === 'consultations' ? 'active' : '' ?>" href="/consultations">
                                <i class="fas fa-stethoscope me-2"></i>
                                Consultations
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentModule === 'hospitalization' ? 'active' : '' ?>" href="/hospitalization">
                                <i class="fas fa-bed me-2"></i>
                                Hospitalisation
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentModule === 'lims' ? 'active' : '' ?>" href="/lims">
                                <i class="fas fa-flask me-2"></i>
                                Laboratoire
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentModule === 'ris' ? 'active' : '' ?>" href="/ris">
                                <i class="fas fa-x-ray me-2"></i>
                                Radiologie
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentModule === 'queue' ? 'active' : '' ?>" href="/queue">
                                <i class="fas fa-clock me-2"></i>
                                File d'attente
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentModule === 'assurance' ? 'active' : '' ?>" href="/assurance">
                                <i class="fas fa-shield-alt me-2"></i>
                                Assurance
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentModule === 'facturation' ? 'active' : '' ?>" href="/facturation">
                                <i class="fas fa-file-invoice-dollar me-2"></i>
                                Facturation
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentModule === 'cash' ? 'active' : '' ?>" href="/cash">
                                <i class="fas fa-cash-register me-2"></i>
                                Caisse
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentModule === 'certificates' ? 'active' : '' ?>" href="/certificates">
                                <i class="fas fa-certificate me-2"></i>
                                Certificats
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentModule === 'reports' ? 'active' : '' ?>" href="/reports">
                                <i class="fas fa-chart-bar me-2"></i>
                                Rapports
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentModule === 'config' ? 'active' : '' ?>" href="/config">
                                <i class="fas fa-cog me-2"></i>
                                Configuration
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><?= $pageTitle ?? 'Tableau de bord' ?></h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-user me-1"></i>
                                Profil
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-sign-out-alt me-1"></i>
                                Déconnexion
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Flash messages -->
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?= $_SESSION['success'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?= $_SESSION['error'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <!-- Page content -->
                <div class="content">
                    <?= $content ?? '' ?>
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="/assets/js/app.js"></script>
    
    <!-- Page specific scripts -->
    <?= $scripts ?? '' ?>
</body>
</html>

