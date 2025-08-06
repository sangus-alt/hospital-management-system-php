<?php
$title = 'Rapports et Analyses';
$pageTitle = 'Rapports et Analyses';
$currentModule = 'reports';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Rapports et Analyses</h4>
                <small class="text-muted">Générez et consultez les rapports d'activité de l'hôpital</small>
            </div>
            <div>
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#generateReportModal">
                    <i class="fas fa-plus me-2"></i>
                    Générer un Rapport
                </button>
                <button type="button" class="btn btn-primary" onclick="exportAllReports()">
                    <i class="fas fa-download me-2"></i>
                    Exporter Tout
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Statistiques rapides -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['total_reports'] ?? 0 ?></h4>
                        <small>Rapports générés</small>
                    </div>
                    <i class="fas fa-chart-bar fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['reports_this_month'] ?? 0 ?></h4>
                        <small>Ce mois-ci</small>
                    </div>
                    <i class="fas fa-calendar-check fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['scheduled_reports'] ?? 0 ?></h4>
                        <small>Rapports programmés</small>
                    </div>
                    <i class="fas fa-clock fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['shared_reports'] ?? 0 ?></h4>
                        <small>Rapports partagés</small>
                    </div>
                    <i class="fas fa-share-alt fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Onglets de navigation -->
<ul class="nav nav-tabs mb-4" id="reportsTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="dashboard-tab" data-bs-toggle="tab" data-bs-target="#dashboard" type="button" role="tab">
            <i class="fas fa-tachometer-alt me-2"></i>Tableau de Bord
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="patients-reports-tab" data-bs-toggle="tab" data-bs-target="#patients-reports" type="button" role="tab">
            <i class="fas fa-users me-2"></i>Rapports Patients
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="financial-tab" data-bs-toggle="tab" data-bs-target="#financial" type="button" role="tab">
            <i class="fas fa-money-bill-wave me-2"></i>Rapports Financiers
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="medical-tab" data-bs-toggle="tab" data-bs-target="#medical" type="button" role="tab">
            <i class="fas fa-heartbeat me-2"></i>Rapports Médicaux
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="custom-tab" data-bs-toggle="tab" data-bs-target="#custom" type="button" role="tab">
            <i class="fas fa-cogs me-2"></i>Rapports Personnalisés
        </button>
    </li>
</ul>

<div class="tab-content" id="reportsTabContent">
    <!-- Onglet Tableau de Bord -->
    <div class="tab-pane fade show active" id="dashboard" role="tabpanel">
        <div class="row">
            <!-- Graphiques principaux -->
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Patients par Mois</h6>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#" onclick="exportChart('patientsChart')">Exporter</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="printChart('patientsChart')">Imprimer</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body">
                                <canvas id="patientsChart" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Revenus Mensuels</h6>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#" onclick="exportChart('revenueChart')">Exporter</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="printChart('revenueChart')">Imprimer</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body">
                                <canvas id="revenueChart" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Consultations par Service</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="departmentChart" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Répartition par Âge</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="ageChart" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Indicateurs clés -->
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="fas fa-chart-line me-2"></i>
                            Indicateurs Clés
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <small class="text-muted">Taux d'occupation</small>
                                <h5 class="mb-0 text-success">85%</h5>
                            </div>
                            <div class="progress" style="width: 60px; height: 8px;">
                                <div class="progress-bar bg-success" style="width: 85%"></div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <small class="text-muted">Temps d'attente moyen</small>
                                <h5 class="mb-0 text-warning">25 min</h5>
                            </div>
                            <i class="fas fa-clock text-warning"></i>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <small class="text-muted">Satisfaction patients</small>
                                <h5 class="mb-0 text-info">4.2/5</h5>
                            </div>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">Revenus vs objectif</small>
                                <h5 class="mb-0 text-primary">92%</h5>
                            </div>
                            <div class="progress" style="width: 60px; height: 8px;">
                                <div class="progress-bar bg-primary" style="width: 92%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rapports récents -->
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="fas fa-history me-2"></i>
                            Rapports Récents
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <?php foreach ($recentReports ?? [] as $report): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= htmlspecialchars($report['title']) ?></strong>
                                        <br><small class="text-muted"><?= date('d/m/Y H:i', strtotime($report['created_at'])) ?></small>
                                    </div>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" onclick="viewReport(<?= $report['id'] ?>)" title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-success" onclick="downloadReport(<?= $report['id'] ?>)" title="Télécharger">
                                            <i class="fas fa-download"></i>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Onglet Rapports Patients -->
    <div class="tab-pane fade" id="patients-reports" role="tabpanel">
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-users fa-3x text-primary mb-3"></i>
                        <h5>Statistiques Patients</h5>
                        <p class="text-muted">Analyse démographique et statistiques des patients</p>
                        <button class="btn btn-primary" onclick="generatePatientStats()">
                            <i class="fas fa-chart-bar me-2"></i>Générer
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-user-clock fa-3x text-success mb-3"></i>
                        <h5>Nouveaux Patients</h5>
                        <p class="text-muted">Rapport des nouveaux patients par période</p>
                        <button class="btn btn-success" onclick="generateNewPatientsReport()">
                            <i class="fas fa-chart-line me-2"></i>Générer
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-heartbeat fa-3x text-danger mb-3"></i>
                        <h5>Historique Médical</h5>
                        <p class="text-muted">Analyse des antécédents et pathologies</p>
                        <button class="btn btn-danger" onclick="generateMedicalHistory()">
                            <i class="fas fa-file-medical me-2"></i>Générer
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Filtres pour rapports patients -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Filtres de Rapport</h6>
            </div>
            <div class="card-body">
                <form id="patientReportFilters" class="row g-3">
                    <div class="col-md-3">
                        <label for="patient_date_from" class="form-label">Date de début</label>
                        <input type="date" class="form-control" id="patient_date_from" name="date_from">
                    </div>
                    <div class="col-md-3">
                        <label for="patient_date_to" class="form-label">Date de fin</label>
                        <input type="date" class="form-control" id="patient_date_to" name="date_to">
                    </div>
                    <div class="col-md-3">
                        <label for="patient_department" class="form-label">Service</label>
                        <select class="form-select" id="patient_department" name="department">
                            <option value="">Tous les services</option>
                            <?php foreach ($departments ?? [] as $dept): ?>
                                <option value="<?= $dept['id'] ?>"><?= htmlspecialchars($dept['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="patient_age_group" class="form-label">Groupe d'âge</label>
                        <select class="form-select" id="patient_age_group" name="age_group">
                            <option value="">Tous les âges</option>
                            <option value="0-17">0-17 ans</option>
                            <option value="18-30">18-30 ans</option>
                            <option value="31-45">31-45 ans</option>
                            <option value="46-60">46-60 ans</option>
                            <option value="60+">60+ ans</option>
                        </select>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Onglet Rapports Financiers -->
    <div class="tab-pane fade" id="financial" role="tabpanel">
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-money-bill-wave fa-3x text-success mb-3"></i>
                        <h5>Rapport de Revenus</h5>
                        <p class="text-muted">Analyse des revenus par période et service</p>
                        <button class="btn btn-success" onclick="generateRevenueReport()">
                            <i class="fas fa-chart-area me-2"></i>Générer
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-file-invoice fa-3x text-info mb-3"></i>
                        <h5>Facturation</h5>
                        <p class="text-muted">Rapport détaillé de la facturation</p>
                        <button class="btn btn-info" onclick="generateBillingReport()">
                            <i class="fas fa-receipt me-2"></i>Générer
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-shield-alt fa-3x text-warning mb-3"></i>
                        <h5>Assurances</h5>
                        <p class="text-muted">Analyse des remboursements d'assurance</p>
                        <button class="btn btn-warning" onclick="generateInsuranceReport()">
                            <i class="fas fa-chart-pie me-2"></i>Générer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Onglet Rapports Médicaux -->
    <div class="tab-pane fade" id="medical" role="tabpanel">
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-stethoscope fa-3x text-primary mb-3"></i>
                        <h5>Consultations</h5>
                        <p class="text-muted">Statistiques des consultations par médecin</p>
                        <button class="btn btn-primary" onclick="generateConsultationReport()">
                            <i class="fas fa-calendar-check me-2"></i>Générer
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-flask fa-3x text-success mb-3"></i>
                        <h5>Laboratoire</h5>
                        <p class="text-muted">Rapport d'activité du laboratoire</p>
                        <button class="btn btn-success" onclick="generateLabReport()">
                            <i class="fas fa-vial me-2"></i>Générer
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-x-ray fa-3x text-info mb-3"></i>
                        <h5>Radiologie</h5>
                        <p class="text-muted">Statistiques des examens radiologiques</p>
                        <button class="btn btn-info" onclick="generateRadiologyReport()">
                            <i class="fas fa-images me-2"></i>Générer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Onglet Rapports Personnalisés -->
    <div class="tab-pane fade" id="custom" role="tabpanel">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Créer un Rapport Personnalisé</h6>
            </div>
            <div class="card-body">
                <form id="customReportForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="report_title" class="form-label">Titre du rapport</label>
                            <input type="text" class="form-control" id="report_title" name="title" required>
                        </div>
                        <div class="col-md-6">
                            <label for="report_type" class="form-label">Type de rapport</label>
                            <select class="form-select" id="report_type" name="type" required>
                                <option value="">Sélectionner...</option>
                                <option value="PATIENT">Patients</option>
                                <option value="FINANCIAL">Financier</option>
                                <option value="MEDICAL">Médical</option>
                                <option value="OPERATIONAL">Opérationnel</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="custom_date_from" class="form-label">Date de début</label>
                            <input type="date" class="form-control" id="custom_date_from" name="date_from">
                        </div>
                        <div class="col-md-4">
                            <label for="custom_date_to" class="form-label">Date de fin</label>
                            <input type="date" class="form-control" id="custom_date_to" name="date_to">
                        </div>
                        <div class="col-md-4">
                            <label for="report_format" class="form-label">Format</label>
                            <select class="form-select" id="report_format" name="format">
                                <option value="PDF">PDF</option>
                                <option value="EXCEL">Excel</option>
                                <option value="CSV">CSV</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="report_description" class="form-label">Description</label>
                            <textarea class="form-control" id="report_description" name="description" rows="3"></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-cog me-2"></i>Générer le Rapport
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Génération de Rapport -->
<div class="modal fade" id="generateReportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-chart-bar me-2"></i>
                    Générer un Rapport
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="generateReportForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="quick_report_type" class="form-label">Type de rapport</label>
                            <select class="form-select" id="quick_report_type" name="type" required>
                                <option value="">Sélectionner...</option>
                                <option value="DAILY_SUMMARY">Résumé quotidien</option>
                                <option value="WEEKLY_SUMMARY">Résumé hebdomadaire</option>
                                <option value="MONTHLY_SUMMARY">Résumé mensuel</option>
                                <option value="PATIENT_STATS">Statistiques patients</option>
                                <option value="REVENUE_REPORT">Rapport de revenus</option>
                                <option value="CONSULTATION_REPORT">Rapport consultations</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="quick_date_from" class="form-label">Date de début</label>
                            <input type="date" class="form-control" id="quick_date_from" name="date_from">
                        </div>
                        <div class="col-md-6">
                            <label for="quick_date_to" class="form-label">Date de fin</label>
                            <input type="date" class="form-control" id="quick_date_to" name="date_to">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="include_charts" name="include_charts" checked>
                                <label class="form-check-label" for="include_charts">
                                    Inclure les graphiques
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-cog me-2"></i>Générer
                    </button>
                </div>
            </form>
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
// Fonctions principales
function viewReport(reportId) {
    window.location.href = `/reports/view/${reportId}`;
}

function downloadReport(reportId) {
    window.open(`/reports/download/${reportId}`, '_blank');
}

function exportAllReports() {
    if (confirm('Exporter tous les rapports ? Cette opération peut prendre du temps.')) {
        window.location.href = '/reports/export-all';
    }
}

function exportChart(chartId) {
    const canvas = document.getElementById(chartId);
    const url = canvas.toDataURL('image/png');
    const link = document.createElement('a');
    link.download = `${chartId}.png`;
    link.href = url;
    link.click();
}

function printChart(chartId) {
    const canvas = document.getElementById(chartId);
    const dataUrl = canvas.toDataURL();
    const windowContent = `
        <html>
        <head><title>Graphique</title></head>
        <body>
            <img src="${dataUrl}" style="width: 100%; height: auto;">
        </body>
        </html>
    `;
    const printWindow = window.open('', '', 'width=800,height=600');
    printWindow.document.open();
    printWindow.document.write(windowContent);
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
}

// Fonctions de génération de rapports
function generatePatientStats() {
    const filters = getPatientFilters();
    generateReport('PATIENT_STATS', filters);
}

function generateNewPatientsReport() {
    const filters = getPatientFilters();
    generateReport('NEW_PATIENTS', filters);
}

function generateMedicalHistory() {
    const filters = getPatientFilters();
    generateReport('MEDICAL_HISTORY', filters);
}

function generateRevenueReport() {
    generateReport('REVENUE_REPORT');
}

function generateBillingReport() {
    generateReport('BILLING_REPORT');
}

function generateInsuranceReport() {
    generateReport('INSURANCE_REPORT');
}

function generateConsultationReport() {
    generateReport('CONSULTATION_REPORT');
}

function generateLabReport() {
    generateReport('LAB_REPORT');
}

function generateRadiologyReport() {
    generateReport('RADIOLOGY_REPORT');
}

function getPatientFilters() {
    const form = document.getElementById('patientReportFilters');
    const formData = new FormData(form);
    return Object.fromEntries(formData.entries());
}

function generateReport(type, filters = {}) {
    const data = {
        type: type,
        ...filters
    };
    
    fetch('/reports/generate', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert('Rapport généré avec succès!');
            if (result.downloadUrl) {
                window.open(result.downloadUrl, '_blank');
            }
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

// Initialisation des graphiques
function initCharts() {
    // Graphique des patients
    const patientsCtx = document.getElementById('patientsChart');
    if (patientsCtx) {
        new Chart(patientsCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun'],
                datasets: [{
                    label: 'Nouveaux patients',
                    data: [65, 78, 90, 81, 95, 102],
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.1)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
    
    // Graphique des revenus
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun'],
                datasets: [{
                    label: 'Revenus (FCFA)',
                    data: [1200000, 1450000, 1300000, 1600000, 1750000, 1900000],
                    backgroundColor: 'rgba(54, 162, 235, 0.8)',
                    borderColor: 'rgba(54, 162, 235, 1)',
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
    
    // Graphique par service
    const departmentCtx = document.getElementById('departmentChart');
    if (departmentCtx) {
        new Chart(departmentCtx, {
            type: 'doughnut',
            data: {
                labels: ['Médecine générale', 'Pédiatrie', 'Chirurgie', 'Gynécologie', 'Urgences'],
                datasets: [{
                    data: [30, 20, 15, 18, 17],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.8)',
                        'rgba(54, 162, 235, 0.8)',
                        'rgba(255, 205, 86, 0.8)',
                        'rgba(75, 192, 192, 0.8)',
                        'rgba(153, 102, 255, 0.8)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
    
    // Graphique par âge
    const ageCtx = document.getElementById('ageChart');
    if (ageCtx) {
        new Chart(ageCtx, {
            type: 'pie',
            data: {
                labels: ['0-17 ans', '18-30 ans', '31-45 ans', '46-60 ans', '60+ ans'],
                datasets: [{
                    data: [15, 25, 30, 20, 10],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.8)',
                        'rgba(54, 162, 235, 0.8)',
                        'rgba(255, 205, 86, 0.8)',
                        'rgba(75, 192, 192, 0.8)',
                        'rgba(153, 102, 255, 0.8)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
}

// Gestion des formulaires
document.getElementById('generateReportForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    generateReport(data.type, data);
    
    const modal = bootstrap.Modal.getInstance(document.getElementById('generateReportModal'));
    modal.hide();
});

document.getElementById('customReportForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    fetch('/reports/custom', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert('Rapport personnalisé créé avec succès!');
            this.reset();
            if (result.downloadUrl) {
                window.open(result.downloadUrl, '_blank');
            }
        } else {
            alert('Erreur: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue');
    });
});

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    initCharts();
    
    // Définir les dates par défaut
    const today = new Date().toISOString().split('T')[0];
    const firstDayOfMonth = new Date(new Date().getFullYear(), new Date().getMonth(), 1).toISOString().split('T')[0];
    
    document.getElementById('patient_date_from').value = firstDayOfMonth;
    document.getElementById('patient_date_to').value = today;
    document.getElementById('quick_date_from').value = firstDayOfMonth;
    document.getElementById('quick_date_to').value = today;
    document.getElementById('custom_date_from').value = firstDayOfMonth;
    document.getElementById('custom_date_to').value = today;
});
</script>
<?php
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

