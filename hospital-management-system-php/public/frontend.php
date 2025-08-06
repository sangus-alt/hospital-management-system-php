<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Système de Gestion Hospitalière</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --accent-color: #28a745;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
            color: white;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.75);
            padding: 0.75rem 1rem;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .sidebar .nav-link.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
        }
        
        .module-header {
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            border-bottom: 1px solid #f0f0f0;
            background-color: white;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .dashboard-stat {
            padding: 20px;
            text-align: center;
        }
        
        .dashboard-stat i {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: var(--primary-color);
        }
        
        .dashboard-stat .number {
            font-size: 2rem;
            font-weight: bold;
            color: #343a40;
        }
        
        .dashboard-stat .label {
            font-size: 1rem;
            color: #6c757d;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: red;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.05);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4 py-3">
                        <h5 class="fw-bold">Hospital Management System</h5>
                        <hr class="text-white-50">
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="#" id="dashboard-link">
                                <i class="bi bi-speedometer2"></i>
                                Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" id="patients-link">
                                <i class="bi bi-people"></i>
                                Patients
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" id="consultations-link">
                                <i class="bi bi-clipboard-plus"></i>
                                Consultations
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" id="lims-link">
                                <i class="bi bi-flask"></i>
                                Laboratoire
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" id="assurance-link">
                                <i class="bi bi-shield-check"></i>
                                Assurance
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" id="facturation-link">
                                <i class="bi bi-receipt"></i>
                                Facturation
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" id="queue-link">
                                <i class="bi bi-list-ol"></i>
                                File d'attente
                                <span class="notification-badge">5</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" id="hospitalization-link">
                                <i class="bi bi-building"></i>
                                Hospitalisation
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" id="pharmacy-link">
                                <i class="bi bi-capsule"></i>
                                Pharmacie
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" id="certificates-link">
                                <i class="bi bi-file-earmark-text"></i>
                                Certificats
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" id="reports-link">
                                <i class="bi bi-graph-up"></i>
                                Rapports
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" id="settings-link">
                                <i class="bi bi-gear"></i>
                                Configuration
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto px-md-4">
                <!-- Dashboard Module -->
                <div class="module" id="dashboard-module">
                    <div class="module-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h2><i class="bi bi-speedometer2"></i> Tableau de bord</h2>
                            </div>
                            <div class="col-auto">
                                <div class="btn-group">
                                    <button class="btn btn-outline-primary">
                                        <i class="bi bi-calendar"></i> Aujourd'hui
                                    </button>
                                    <button class="btn btn-outline-primary">
                                        <i class="bi bi-calendar-week"></i> Cette semaine
                                    </button>
                                    <button class="btn btn-outline-primary">
                                        <i class="bi bi-calendar-month"></i> Ce mois
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card mb-4">
                                <div class="dashboard-stat">
                                    <i class="bi bi-people"></i>
                                    <div class="number">248</div>
                                    <div class="label">Patients aujourd'hui</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card mb-4">
                                <div class="dashboard-stat">
                                    <i class="bi bi-clipboard-plus"></i>
                                    <div class="number">157</div>
                                    <div class="label">Consultations</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card mb-4">
                                <div class="dashboard-stat">
                                    <i class="bi bi-receipt"></i>
                                    <div class="number">35</div>
                                    <div class="label">Factures</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card mb-4">
                                <div class="dashboard-stat">
                                    <i class="bi bi-building"></i>
                                    <div class="number">12</div>
                                    <div class="label">Lits occupés</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5>Patients récents</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Patient</th>
                                                <th>Service</th>
                                                <th>Statut</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>P-2023-001</td>
                                                <td>Jean Dupont</td>
                                                <td>Consultation</td>
                                                <td><span class="badge bg-success">Terminé</span></td>
                                            </tr>
                                            <tr>
                                                <td>P-2023-002</td>
                                                <td>Marie Martin</td>
                                                <td>Laboratoire</td>
                                                <td><span class="badge bg-warning">En attente</span></td>
                                            </tr>
                                            <tr>
                                                <td>P-2023-003</td>
                                                <td>Paul Durand</td>
                                                <td>Radiologie</td>
                                                <td><span class="badge bg-primary">En cours</span></td>
                                            </tr>
                                            <tr>
                                                <td>P-2023-004</td>
                                                <td>Sophie Petit</td>
                                                <td>Chirurgie</td>
                                                <td><span class="badge bg-info">Planifié</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5>Rendez-vous aujourd'hui</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Heure</th>
                                                <th>Patient</th>
                                                <th>Médecin</th>
                                                <th>Statut</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>09:00</td>
                                                <td>Louis Bernard</td>
                                                <td>Dr. Leclerc</td>
                                                <td><span class="badge bg-success">Terminé</span></td>
                                            </tr>
                                            <tr>
                                                <td>10:30</td>
                                                <td>Anne Dubois</td>
                                                <td>Dr. Moreau</td>
                                                <td><span class="badge bg-success">Terminé</span></td>
                                            </tr>
                                            <tr>
                                                <td>13:15</td>
                                                <td>Pierre Leroy</td>
                                                <td>Dr. Martin</td>
                                                <td><span class="badge bg-primary">En cours</span></td>
                                            </tr>
                                            <tr>
                                                <td>15:45</td>
                                                <td>Claire Girard</td>
                                                <td>Dr. Leclerc</td>
                                                <td><span class="badge bg-warning">En attente</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Other modules would be implemented here -->
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
    <script>
        // Simple navigation
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-link');
            const modules = document.querySelectorAll('.module');
            
            // Show only dashboard module initially
            modules.forEach(module => {
                if (module.id !== 'dashboard-module') {
                    module.style.display = 'none';
                }
            });
            
            // Handle navigation clicks
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Remove active class from all links
                    navLinks.forEach(navLink => navLink.classList.remove('active'));
                    
                    // Add active class to clicked link
                    this.classList.add('active');
                    
                    // Get module ID from link ID
                    const moduleId = this.id.replace('-link', '-module');
                    
                    // Hide all modules
                    modules.forEach(module => {
                        module.style.display = 'none';
                    });
                    
                    // Show selected module if it exists
                    const selectedModule = document.getElementById(moduleId);
                    if (selectedModule) {
                        selectedModule.style.display = 'block';
                    } else {
                        // Show dashboard as fallback
                        document.getElementById('dashboard-module').style.display = 'block';
                        alert('Module en développement: ' + this.textContent.trim());
                    }
                });
            });
        });
    </script>
</body>
</html>