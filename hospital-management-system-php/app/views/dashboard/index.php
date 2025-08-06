<?php
$title = 'Tableau de Bord';
$pageTitle = 'Tableau de Bord';
$currentModule = 'dashboard';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Tableau de Bord</h4>
                <small class="text-muted">Vue d'ensemble de l'activité hospitalière - <?= date('d/m/Y') ?></small>
            </div>
            <div>
                <button type="button" class="btn btn-outline-primary" onclick="refreshDashboard()">
                    <i class="fas fa-sync-alt me-2"></i>
                    Actualiser
                </button>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#customizeModal">
                    <i class="fas fa-cog me-2"></i>
                    Personnaliser
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Statistiques principales -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h3 class="mb-0"><?= $dashboardSummary['patientCount'] ?? 0 ?></h3>
                        <small>Nouveaux Patients</small>
                        <br><small class="opacity-75">Aujourd'hui</small>
                    </div>
                    <i class="fas fa-user-plus fa-2x opacity-75"></i>
                </div>
                <div class="mt-2">
                    <a href="/patients" class="text-white text-decoration-none">
                        <small><i class="fas fa-arrow-right me-1"></i>Voir tous les patients</small>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h3 class="mb-0"><?= $dashboardSummary['consultationCount'] ?? 0 ?></h3>
                        <small>Consultations</small>
                        <br><small class="opacity-75">Aujourd'hui</small>
                    </div>
                    <i class="fas fa-stethoscope fa-2x opacity-75"></i>
                </div>
                <div class="mt-2">
                    <a href="/consultations" class="text-white text-decoration-none">
                        <small><i class="fas fa-arrow-right me-1"></i>Voir les consultations</small>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h3 class="mb-0"><?= $dashboardSummary['invoiceCount'] ?? 0 ?></h3>
                        <small>Factures</small>
                        <br><small class="opacity-75">Aujourd'hui</small>
                    </div>
                    <i class="fas fa-file-invoice fa-2x opacity-75"></i>
                </div>
                <div class="mt-2">
                    <a href="/facturation" class="text-white text-decoration-none">
                        <small><i class="fas fa-arrow-right me-1"></i>Voir la facturation</small>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h3 class="mb-0"><?= number_format($dashboardSummary['revenue'] ?? 0, 0, ',', ' ') ?></h3>
                        <small>FCFA Revenus</small>
                        <br><small class="opacity-75">Aujourd'hui</small>
                    </div>
                    <i class="fas fa-money-bill-wave fa-2x opacity-75"></i>
                </div>
                <div class="mt-2">
                    <a href="/cash" class="text-white text-decoration-none">
                        <small><i class="fas fa-arrow-right me-1"></i>Voir la caisse</small>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Widgets principaux -->
<div class="row">
    <!-- Colonne gauche -->
    <div class="col-lg-8">
        <!-- Rendez-vous du jour -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-calendar-check me-2"></i>
                    Rendez-vous d'Aujourd'hui
                </h5>
                <span class="badge bg-primary"><?= count($todayAppointments ?? []) ?> rendez-vous</span>
            </div>
            <div class="card-body">
                <?php if (empty($todayAppointments)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Aucun rendez-vous programmé pour aujourd'hui</p>
                        <a href="/consultations/create" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Programmer un rendez-vous
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Heure</th>
                                    <th>Patient</th>
                                    <th>Type</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($todayAppointments as $appointment): ?>
                                    <tr>
                                        <td>
                                            <strong><?= date('H:i', strtotime($appointment['start_time'])) ?></strong>
                                            <?php if (!empty($appointment['end_time'])): ?>
                                                <br><small class="text-muted">- <?= date('H:i', strtotime($appointment['end_time'])) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle me-2">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <div>
                                                    <strong><?= htmlspecialchars($appointment['patient_first_name'] . ' ' . $appointment['patient_last_name']) ?></strong>
                                                    <br><small class="text-muted">ID: <?= $appointment['patient_id'] ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?= htmlspecialchars($appointment['consultation_type'] ?? 'Consultation') ?></span>
                                        </td>
                                        <td>
                                            <?php
                                            $statusColors = [
                                                'SCHEDULED' => 'secondary',
                                                'IN_PROGRESS' => 'warning',
                                                'COMPLETED' => 'success',
                                                'CANCELLED' => 'danger'
                                            ];
                                            $statusLabels = [
                                                'SCHEDULED' => 'Programmé',
                                                'IN_PROGRESS' => 'En cours',
                                                'COMPLETED' => 'Terminé',
                                                'CANCELLED' => 'Annulé'
                                            ];
                                            ?>
                                            <span class="badge bg-<?= $statusColors[$appointment['status']] ?? 'secondary' ?>">
                                                <?= $statusLabels[$appointment['status']] ?? $appointment['status'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary" onclick="viewPatient(<?= $appointment['patient_id'] ?>)" title="Voir patient">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <?php if ($appointment['status'] === 'SCHEDULED'): ?>
                                                    <button class="btn btn-outline-success" onclick="startConsultation(<?= $appointment['id'] ?>)" title="Commencer">
                                                        <i class="fas fa-play"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Graphiques -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Consultations par Jour (7 derniers jours)</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="consultationsChart" height="200"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Revenus par Jour (7 derniers jours)</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="revenueChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Colonne droite -->
    <div class="col-lg-4">
        <!-- Patients récents -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="fas fa-user-clock me-2"></i>
                    Patients Récents
                </h6>
                <a href="/patients" class="btn btn-sm btn-outline-primary">Voir tous</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentPatients)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-users fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">Aucun patient récent</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentPatients as $patient): ?>
                            <div class="list-group-item d-flex align-items-center">
                                <div class="avatar-circle me-3">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <strong><?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?></strong>
                                        <small class="text-muted"><?= date('H:i', strtotime($patient['created_at'])) ?></small>
                                    </div>
                                    <small class="text-muted">
                                        <?= htmlspecialchars($patient['department_name'] ?? 'Service non défini') ?>
                                        • ID: <?= $patient['unique_id'] ?? $patient['id'] ?>
                                    </small>
                                </div>
                                <button class="btn btn-sm btn-outline-primary" onclick="viewPatient(<?= $patient['id'] ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Alertes et notifications -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-bell me-2"></i>
                    Alertes & Notifications
                </h6>
            </div>
            <div class="card-body">
                <div class="alert alert-warning d-flex align-items-center" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <div>
                        <strong>5 factures</strong> en attente de paiement
                        <br><a href="/facturation?status=pending" class="alert-link">Voir les factures</a>
                    </div>
                </div>
                
                <div class="alert alert-info d-flex align-items-center" role="alert">
                    <i class="fas fa-flask me-2"></i>
                    <div>
                        <strong>3 résultats</strong> de laboratoire prêts
                        <br><a href="/lims?status=ready" class="alert-link">Voir les résultats</a>
                    </div>
                </div>
                
                <div class="alert alert-success d-flex align-items-center" role="alert">
                    <i class="fas fa-bed me-2"></i>
                    <div>
                        <strong>12 lits</strong> disponibles
                        <br><a href="/hospitalization" class="alert-link">Voir l'occupation</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Accès rapide -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-bolt me-2"></i>
                    Accès Rapide
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="/patients/create" class="btn btn-primary">
                        <i class="fas fa-user-plus me-2"></i>Nouveau Patient
                    </a>
                    <a href="/consultations/create" class="btn btn-success">
                        <i class="fas fa-calendar-plus me-2"></i>Nouvelle Consultation
                    </a>
                    <a href="/facturation/create" class="btn btn-info">
                        <i class="fas fa-file-invoice me-2"></i>Nouvelle Facture
                    </a>
                    <a href="/queue" class="btn btn-warning">
                        <i class="fas fa-ticket-alt me-2"></i>File d'Attente
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de personnalisation -->
<div class="modal fade" id="customizeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-cog me-2"></i>
                    Personnaliser le Tableau de Bord
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="customizeForm">
                    <div class="mb-3">
                        <label class="form-label">Widgets à afficher</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="widget_appointments" checked>
                            <label class="form-check-label" for="widget_appointments">
                                Rendez-vous du jour
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="widget_patients" checked>
                            <label class="form-check-label" for="widget_patients">
                                Patients récents
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="widget_alerts" checked>
                            <label class="form-check-label" for="widget_alerts">
                                Alertes et notifications
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="widget_charts" checked>
                            <label class="form-check-label" for="widget_charts">
                                Graphiques
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="refresh_interval" class="form-label">Actualisation automatique</label>
                        <select class="form-select" id="refresh_interval">
                            <option value="0">Désactivée</option>
                            <option value="30">30 secondes</option>
                            <option value="60" selected>1 minute</option>
                            <option value="300">5 minutes</option>
                            <option value="600">10 minutes</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" onclick="saveCustomization()">
                    <i class="fas fa-save me-2"></i>Sauvegarder
                </button>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

// Scripts spécifiques à la page
ob_start();
?>
<style>
.avatar-circle {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 14px;
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.alert {
    border: none;
    border-radius: 0.5rem;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Variables globales
let refreshInterval = null;

// Fonctions principales
function viewPatient(patientId) {
    window.location.href = `/patients/view/${patientId}`;
}

function startConsultation(consultationId) {
    if (confirm('Commencer cette consultation ?')) {
        fetch(`/consultations/start/${consultationId}`, {
            method: 'POST'
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                location.reload();
            } else {
                alert('Erreur: ' + result.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Une erreur est survenue');
        });
    }
}

function refreshDashboard() {
    location.reload();
}

function saveCustomization() {
    const formData = new FormData(document.getElementById('customizeForm'));
    const data = Object.fromEntries(formData.entries());
    
    // Sauvegarder les préférences
    localStorage.setItem('dashboardPreferences', JSON.stringify(data));
    
    // Fermer la modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('customizeModal'));
    modal.hide();
    
    // Appliquer les changements
    applyCustomization();
}

function applyCustomization() {
    const preferences = JSON.parse(localStorage.getItem('dashboardPreferences') || '{}');
    
    // Appliquer l'actualisation automatique
    if (preferences.refresh_interval && preferences.refresh_interval > 0) {
        setAutoRefresh(parseInt(preferences.refresh_interval));
    }
}

function setAutoRefresh(seconds) {
    if (refreshInterval) {
        clearInterval(refreshInterval);
    }
    
    refreshInterval = setInterval(() => {
        refreshDashboard();
    }, seconds * 1000);
}

// Initialisation des graphiques
function initCharts() {
    // Graphique des consultations
    const consultationsCtx = document.getElementById('consultationsChart');
    if (consultationsCtx) {
        new Chart(consultationsCtx, {
            type: 'line',
            data: {
                labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
                datasets: [{
                    label: 'Consultations',
                    data: [12, 19, 15, 25, 22, 18, 20],
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.1)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
    
    // Graphique des revenus
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
                datasets: [{
                    label: 'Revenus (FCFA)',
                    data: [150000, 230000, 180000, 320000, 280000, 200000, 250000],
                    backgroundColor: 'rgba(255, 193, 7, 0.8)',
                    borderColor: 'rgba(255, 193, 7, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString() + ' FCFA';
                            }
                        }
                    }
                }
            }
        });
    }
}

// Chargement des données en temps réel
function loadDashboardData() {
    fetch('/dashboard/api/summary')
    .then(response => response.json())
    .then(data => {
        // Mettre à jour les statistiques
        updateStatistics(data);
    })
    .catch(error => {
        console.error('Erreur lors du chargement des données:', error);
    });
}

function updateStatistics(data) {
    // Mettre à jour les cartes de statistiques
    if (data.patientCount !== undefined) {
        document.querySelector('.card.bg-primary h3').textContent = data.patientCount;
    }
    if (data.consultationCount !== undefined) {
        document.querySelector('.card.bg-success h3').textContent = data.consultationCount;
    }
    if (data.invoiceCount !== undefined) {
        document.querySelector('.card.bg-info h3').textContent = data.invoiceCount;
    }
    if (data.revenue !== undefined) {
        document.querySelector('.card.bg-warning h3').textContent = data.revenue.toLocaleString();
    }
}

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    initCharts();
    applyCustomization();
    
    // Charger les préférences sauvegardées
    const preferences = JSON.parse(localStorage.getItem('dashboardPreferences') || '{}');
    if (preferences.refresh_interval) {
        document.getElementById('refresh_interval').value = preferences.refresh_interval;
    }
});

// Nettoyage à la fermeture de la page
window.addEventListener('beforeunload', function() {
    if (refreshInterval) {
        clearInterval(refreshInterval);
    }
});
</script>
<?php
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

