<?php
$title = 'Visualiser Rapport';
$pageTitle = 'Visualiser Rapport';
$currentModule = 'reports';

ob_start();
?>

<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Accueil</a></li>
                <li class="breadcrumb-item"><a href="/reports">Rapports</a></li>
                <li class="breadcrumb-item active">Visualiser</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <!-- En-tête du rapport -->
        <div class="card mb-4">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="mb-0">
                            <i class="fas fa-chart-bar me-2"></i>
                            <?= htmlspecialchars($report['title'] ?? 'Rapport') ?>
                        </h4>
                        <small class="text-muted">
                            <?= htmlspecialchars($report['description'] ?? '') ?>
                        </small>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="btn-group">
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="exportReport('pdf')">
                                <i class="fas fa-file-pdf me-1"></i>
                                PDF
                            </button>
                            <button type="button" class="btn btn-outline-success btn-sm" onclick="exportReport('excel')">
                                <i class="fas fa-file-excel me-1"></i>
                                Excel
                            </button>
                            <button type="button" class="btn btn-outline-info btn-sm" onclick="printReport()">
                                <i class="fas fa-print me-1"></i>
                                Imprimer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Type de rapport:</strong> <?= getReportTypeLabel($report['type'] ?? '') ?></p>
                        <p class="mb-1"><strong>Période:</strong> 
                            <?php if (isset($report['startDate']) && isset($report['endDate'])): ?>
                                Du <?= date('d/m/Y', strtotime($report['startDate'])) ?> 
                                au <?= date('d/m/Y', strtotime($report['endDate'])) ?>
                            <?php else: ?>
                                Non spécifiée
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Généré le:</strong> 
                            <?= isset($report['createdAt']) ? date('d/m/Y à H:i', strtotime($report['createdAt'])) : '' ?>
                        </p>
                        <p class="mb-1"><strong>Statut:</strong> 
                            <span class="badge bg-<?= getReportStatusColor($report['status'] ?? '') ?>">
                                <?= getReportStatusLabel($report['status'] ?? '') ?>
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contenu du rapport -->
        <div id="report-content">
            <?php if (($report['type'] ?? '') === 'patient_statistics'): ?>
                <?php include 'partials/patient_statistics.php'; ?>
            <?php elseif (($report['type'] ?? '') === 'revenue_report'): ?>
                <?php include 'partials/revenue_report.php'; ?>
            <?php elseif (($report['type'] ?? '') === 'consultation_report'): ?>
                <?php include 'partials/consultation_report.php'; ?>
            <?php elseif (($report['type'] ?? '') === 'queue_analysis'): ?>
                <?php include 'partials/queue_analysis.php'; ?>
            <?php else: ?>
                <!-- Rapport générique -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-file-alt me-2"></i>
                            Contenu du rapport
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($report['content'])): ?>
                            <div class="report-content">
                                <?= $report['content'] ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucun contenu disponible pour ce rapport.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Statistiques rapides -->
        <?php if (isset($reportData)): ?>
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="display-6 text-primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <h5 class="card-title"><?= $reportData['totalPatients'] ?? 0 ?></h5>
                        <p class="card-text text-muted">Total Patients</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="display-6 text-success">
                            <i class="fas fa-stethoscope"></i>
                        </div>
                        <h5 class="card-title"><?= $reportData['totalConsultations'] ?? 0 ?></h5>
                        <p class="card-text text-muted">Consultations</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="display-6 text-warning">
                            <i class="fas fa-euro-sign"></i>
                        </div>
                        <h5 class="card-title"><?= number_format($reportData['totalRevenue'] ?? 0, 2) ?> €</h5>
                        <p class="card-text text-muted">Revenus</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="display-6 text-info">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h5 class="card-title"><?= $reportData['avgWaitTime'] ?? 0 ?> min</h5>
                        <p class="card-text text-muted">Temps d'attente moyen</p>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Graphiques -->
        <?php if (isset($chartData)): ?>
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Évolution des patients</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="patientsChart" height="200"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Répartition des services</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="servicesChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Tableaux de données -->
        <?php if (isset($tableData)): ?>
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-table me-2"></i>
                    Données détaillées
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="reportTable">
                        <thead>
                            <tr>
                                <?php if (!empty($tableData)): ?>
                                    <?php foreach (array_keys($tableData[0]) as $column): ?>
                                        <th><?= ucfirst(str_replace('_', ' ', $column)) ?></th>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($tableData)): ?>
                                <?php foreach ($tableData as $row): ?>
                                    <tr>
                                        <?php foreach ($row as $value): ?>
                                            <td><?= htmlspecialchars($value) ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Actions -->
        <div class="card mt-4">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <a href="/reports" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>
                        Retour aux rapports
                    </a>
                    <div>
                        <button type="button" class="btn btn-outline-primary me-2" onclick="refreshReport()">
                            <i class="fas fa-sync me-2"></i>
                            Actualiser
                        </button>
                        <button type="button" class="btn btn-outline-info me-2" onclick="scheduleReport()">
                            <i class="fas fa-calendar me-2"></i>
                            Programmer
                        </button>
                        <a href="/reports/edit/<?= $report['id'] ?? '' ?>" class="btn btn-primary">
                            <i class="fas fa-edit me-2"></i>
                            Modifier
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de programmation -->
<div class="modal fade" id="scheduleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-calendar me-2"></i>
                    Programmer le rapport
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="scheduleForm">
                    <div class="mb-3">
                        <label for="frequency" class="form-label">Fréquence</label>
                        <select class="form-select" id="frequency" name="frequency">
                            <option value="daily">Quotidien</option>
                            <option value="weekly">Hebdomadaire</option>
                            <option value="monthly">Mensuel</option>
                            <option value="quarterly">Trimestriel</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="startDate" class="form-label">Date de début</label>
                        <input type="date" class="form-control" id="startDate" name="startDate" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email de notification</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               placeholder="admin@hopital.ma">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" onclick="saveSchedule()">
                    <i class="fas fa-save me-2"></i>
                    Programmer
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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialiser les graphiques si des données sont disponibles
    <?php if (isset($chartData)): ?>
    initializeCharts();
    <?php endif; ?>
    
    // Initialiser DataTable si disponible
    <?php if (isset($tableData)): ?>
    $('#reportTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/fr-FR.json'
        },
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
    });
    <?php endif; ?>
});

<?php if (isset($chartData)): ?>
function initializeCharts() {
    // Graphique des patients
    const patientsCtx = document.getElementById('patientsChart').getContext('2d');
    new Chart(patientsCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($chartData['dates'] ?? []) ?>,
            datasets: [{
                label: 'Nouveaux patients',
                data: <?= json_encode($chartData['patients'] ?? []) ?>,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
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
    
    // Graphique des services
    const servicesCtx = document.getElementById('servicesChart').getContext('2d');
    new Chart(servicesCtx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($chartData['serviceLabels'] ?? []) ?>,
            datasets: [{
                data: <?= json_encode($chartData['serviceData'] ?? []) ?>,
                backgroundColor: [
                    '#FF6384',
                    '#36A2EB',
                    '#FFCE56',
                    '#4BC0C0',
                    '#9966FF',
                    '#FF9F40'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
}
<?php endif; ?>

function exportReport(format) {
    const reportId = <?= $report['id'] ?? 0 ?>;
    const url = `/api/reports/${reportId}/export?format=${format}`;
    
    // Créer un lien de téléchargement
    const link = document.createElement('a');
    link.href = url;
    link.download = `rapport_${reportId}.${format}`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

function printReport() {
    // Masquer les éléments non nécessaires pour l'impression
    const elementsToHide = document.querySelectorAll('.btn, .breadcrumb, nav');
    elementsToHide.forEach(el => el.style.display = 'none');
    
    // Imprimer
    window.print();
    
    // Restaurer les éléments
    elementsToHide.forEach(el => el.style.display = '');
}

function refreshReport() {
    const reportId = <?= $report['id'] ?? 0 ?>;
    
    fetch(`/api/reports/${reportId}/refresh`, {
        method: 'POST',
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Erreur réseau');
        }
        return response.json();
    })
    .then(result => {
        if (result.success) {
            showAlert('success', 'Rapport actualisé avec succès !');
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            throw new Error(result.message || 'Erreur lors de l\'actualisation');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showAlert('danger', 'Erreur lors de l\'actualisation : ' + error.message);
    });
}

function scheduleReport() {
    const modal = new bootstrap.Modal(document.getElementById('scheduleModal'));
    modal.show();
}

function saveSchedule() {
    const formData = new FormData(document.getElementById('scheduleForm'));
    const data = Object.fromEntries(formData.entries());
    data.reportId = <?= $report['id'] ?? 0 ?>;
    
    fetch('/api/reports/schedule', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Erreur réseau');
        }
        return response.json();
    })
    .then(result => {
        if (result.success) {
            showAlert('success', 'Rapport programmé avec succès !');
            bootstrap.Modal.getInstance(document.getElementById('scheduleModal')).hide();
        } else {
            throw new Error(result.message || 'Erreur lors de la programmation');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showAlert('danger', 'Erreur lors de la programmation : ' + error.message);
    });
}

function showAlert(type, message) {
    const alert = document.createElement('div');
    alert.className = `alert alert-${type} alert-dismissible fade show`;
    alert.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.querySelector('.container-fluid .row .col-12').insertBefore(alert, document.querySelector('.container-fluid .row .col-12 .card'));
}
</script>
<?php
$scripts = ob_get_clean();

// Fonctions helper
function getReportTypeLabel($type) {
    switch ($type) {
        case 'patient_statistics': return 'Statistiques des patients';
        case 'revenue_report': return 'Rapport de revenus';
        case 'consultation_report': return 'Rapport de consultations';
        case 'queue_analysis': return 'Analyse de la file d\'attente';
        default: return 'Rapport personnalisé';
    }
}

function getReportStatusColor($status) {
    switch ($status) {
        case 'DRAFT': return 'secondary';
        case 'PUBLISHED': return 'success';
        case 'ARCHIVED': return 'warning';
        default: return 'secondary';
    }
}

function getReportStatusLabel($status) {
    switch ($status) {
        case 'DRAFT': return 'Brouillon';
        case 'PUBLISHED': return 'Publié';
        case 'ARCHIVED': return 'Archivé';
        default: return 'Inconnu';
    }
}

include __DIR__ . '/../layouts/main.php';
?>

