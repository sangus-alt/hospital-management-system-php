<?php
$title = 'Nouveau Rapport - Rapports';
$pageTitle = 'Nouveau Rapport - Rapports';
$currentModule = 'reports';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Générer un Nouveau Rapport</h4>
                <small class="text-muted">Créer un rapport personnalisé pour l'analyse des données</small>
            </div>
            <div>
                <a href="/reports" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Retour aux Rapports
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Configuration du Rapport</h6>
            </div>
            <div class="card-body">
                <form id="reportForm" method="POST" action="/reports/generate">
                    <div class="row">
                        <!-- Type de rapport -->
                        <div class="col-md-6 mb-3">
                            <label for="report_type" class="form-label">Type de Rapport <span class="text-danger">*</span></label>
                            <select class="form-select" id="report_type" name="report_type" required>
                                <option value="">Sélectionner...</option>
                                <option value="PATIENT_STATISTICS">Statistiques Patients</option>
                                <option value="CONSULTATION_REPORT">Rapport Consultations</option>
                                <option value="LABORATORY_REPORT">Rapport Laboratoire</option>
                                <option value="RADIOLOGY_REPORT">Rapport Radiologie</option>
                                <option value="FINANCIAL_REPORT">Rapport Financier</option>
                                <option value="HOSPITALIZATION_REPORT">Rapport Hospitalisation</option>
                                <option value="QUEUE_ANALYTICS">Analyse File d'Attente</option>
                                <option value="CUSTOM_REPORT">Rapport Personnalisé</option>
                            </select>
                        </div>

                        <!-- Titre du rapport -->
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Titre du Rapport <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   placeholder="Titre descriptif du rapport" required>
                        </div>

                        <!-- Période -->
                        <div class="col-md-6 mb-3">
                            <label for="date_from" class="form-label">Date de Début <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="date_from" name="date_from" 
                                   value="<?= date('Y-m-01') ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="date_to" class="form-label">Date de Fin <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="date_to" name="date_to" 
                                   value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <!-- Filtres par patient -->
                        <div class="col-md-6 mb-3">
                            <label for="patient_filter" class="form-label">Filtrer par Patient</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="patient_search" 
                                       placeholder="Rechercher un patient...">
                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#patientSearchModal">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            <input type="hidden" id="patient_id" name="patient_id">
                        </div>

                        <!-- Service/Département -->
                        <div class="col-md-6 mb-3">
                            <label for="department" class="form-label">Service</label>
                            <select class="form-select" id="department" name="department">
                                <option value="">Tous les services</option>
                                <option value="MEDICINE">Médecine Interne</option>
                                <option value="SURGERY">Chirurgie</option>
                                <option value="PEDIATRICS">Pédiatrie</option>
                                <option value="GYNECOLOGY">Gynécologie</option>
                                <option value="CARDIOLOGY">Cardiologie</option>
                                <option value="NEUROLOGY">Neurologie</option>
                                <option value="ORTHOPEDICS">Orthopédie</option>
                                <option value="ICU">Soins Intensifs</option>
                                <option value="EMERGENCY">Urgences</option>
                            </select>
                        </div>

                        <!-- Médecin -->
                        <div class="col-md-6 mb-3">
                            <label for="doctor" class="form-label">Médecin</label>
                            <input type="text" class="form-control" id="doctor" name="doctor" 
                                   placeholder="Nom du médecin (optionnel)">
                        </div>

                        <!-- Format de sortie -->
                        <div class="col-md-6 mb-3">
                            <label for="output_format" class="form-label">Format de Sortie</label>
                            <select class="form-select" id="output_format" name="output_format">
                                <option value="PDF" selected>PDF</option>
                                <option value="EXCEL">Excel</option>
                                <option value="CSV">CSV</option>
                                <option value="HTML">HTML</option>
                            </select>
                        </div>

                        <!-- Métriques à inclure -->
                        <div class="col-12 mb-3">
                            <label class="form-label">Métriques à Inclure</label>
                            <div class="row" id="metrics_options">
                                <!-- Les options seront chargées dynamiquement selon le type de rapport -->
                            </div>
                        </div>

                        <!-- Graphiques -->
                        <div class="col-12 mb-3">
                            <label class="form-label">Graphiques</label>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="include_charts" name="include_charts" value="1" checked>
                                        <label class="form-check-label" for="include_charts">
                                            Inclure des graphiques
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="include_trends" name="include_trends" value="1">
                                        <label class="form-check-label" for="include_trends">
                                            Analyse des tendances
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="include_comparisons" name="include_comparisons" value="1">
                                        <label class="form-check-label" for="include_comparisons">
                                            Comparaisons périodiques
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" 
                                      placeholder="Description ou objectif du rapport..."></textarea>
                        </div>

                        <!-- Options avancées -->
                        <div class="col-12 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="schedule_report" name="schedule_report" value="1">
                                <label class="form-check-label" for="schedule_report">
                                    Programmer ce rapport (récurrent)
                                </label>
                            </div>
                        </div>

                        <!-- Fréquence (si programmé) -->
                        <div class="col-md-6 mb-3" id="schedule_frequency" style="display: none;">
                            <label for="frequency" class="form-label">Fréquence</label>
                            <select class="form-select" id="frequency" name="frequency">
                                <option value="DAILY">Quotidien</option>
                                <option value="WEEKLY">Hebdomadaire</option>
                                <option value="MONTHLY" selected>Mensuel</option>
                                <option value="QUARTERLY">Trimestriel</option>
                                <option value="YEARLY">Annuel</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/reports" class="btn btn-secondary">Annuler</a>
                        <button type="button" class="btn btn-outline-primary" onclick="previewReport()">
                            <i class="fas fa-eye me-2"></i>
                            Aperçu
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-chart-bar me-2"></i>
                            Générer le Rapport
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Modèles de rapports -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Modèles Prédéfinis</h6>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <button type="button" class="list-group-item list-group-item-action" 
                            onclick="loadTemplate('monthly_patients')">
                        <i class="fas fa-users me-2"></i>
                        Rapport Mensuel Patients
                    </button>
                    <button type="button" class="list-group-item list-group-item-action" 
                            onclick="loadTemplate('financial_summary')">
                        <i class="fas fa-money-bill me-2"></i>
                        Résumé Financier
                    </button>
                    <button type="button" class="list-group-item list-group-item-action" 
                            onclick="loadTemplate('lab_activity')">
                        <i class="fas fa-flask me-2"></i>
                        Activité Laboratoire
                    </button>
                    <button type="button" class="list-group-item list-group-item-action" 
                            onclick="loadTemplate('bed_occupancy')">
                        <i class="fas fa-bed me-2"></i>
                        Occupation des Lits
                    </button>
                </div>
            </div>
        </div>

        <!-- Aperçu des données -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Aperçu des Données</h6>
            </div>
            <div class="card-body">
                <div id="data_preview">
                    <p class="text-muted">Configurez le rapport pour voir l'aperçu des données</p>
                </div>
            </div>
        </div>

        <!-- Rapports récents -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Rapports Récents</h6>
            </div>
            <div class="card-body">
                <div id="recent_reports">
                    <p class="text-muted">Chargement...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const reportType = document.getElementById('report_type');
    const scheduleCheckbox = document.getElementById('schedule_report');
    const scheduleFrequency = document.getElementById('schedule_frequency');
    
    // Afficher/masquer les options de programmation
    scheduleCheckbox.addEventListener('change', function() {
        scheduleFrequency.style.display = this.checked ? 'block' : 'none';
    });

    // Charger les métriques selon le type de rapport
    reportType.addEventListener('change', function() {
        loadMetricsOptions(this.value);
        updateDataPreview();
    });

    // Charger les rapports récents
    loadRecentReports();
});

function loadMetricsOptions(reportType) {
    const container = document.getElementById('metrics_options');
    const metrics = {
        'PATIENT_STATISTICS': [
            'Nouveaux patients', 'Patients par âge', 'Patients par sexe', 'Patients par service'
        ],
        'CONSULTATION_REPORT': [
            'Nombre de consultations', 'Consultations par médecin', 'Durée moyenne', 'Taux de satisfaction'
        ],
        'LABORATORY_REPORT': [
            'Tests effectués', 'Temps de traitement', 'Tests par type', 'Résultats anormaux'
        ],
        'FINANCIAL_REPORT': [
            'Revenus totaux', 'Paiements par méthode', 'Factures impayées', 'Évolution mensuelle'
        ]
    };

    const reportMetrics = metrics[reportType] || [];
    let html = '';
    
    reportMetrics.forEach((metric, index) => {
        html += `
            <div class="col-md-6">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="metric_${index}" 
                           name="metrics[]" value="${metric}" checked>
                    <label class="form-check-label" for="metric_${index}">
                        ${metric}
                    </label>
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

function loadTemplate(templateType) {
    const templates = {
        monthly_patients: {
            report_type: 'PATIENT_STATISTICS',
            title: 'Rapport Mensuel des Patients',
            description: 'Statistiques complètes des patients pour le mois en cours'
        },
        financial_summary: {
            report_type: 'FINANCIAL_REPORT',
            title: 'Résumé Financier Mensuel',
            description: 'Analyse des revenus et transactions financières'
        },
        lab_activity: {
            report_type: 'LABORATORY_REPORT',
            title: 'Activité du Laboratoire',
            description: 'Rapport d\'activité et performance du laboratoire'
        },
        bed_occupancy: {
            report_type: 'HOSPITALIZATION_REPORT',
            title: 'Taux d\'Occupation des Lits',
            description: 'Analyse de l\'occupation des lits par service'
        }
    };

    const template = templates[templateType];
    if (template) {
        document.getElementById('report_type').value = template.report_type;
        document.getElementById('title').value = template.title;
        document.getElementById('description').value = template.description;
        
        // Déclencher l'événement change pour charger les métriques
        document.getElementById('report_type').dispatchEvent(new Event('change'));
    }
}

function updateDataPreview() {
    const reportType = document.getElementById('report_type').value;
    const dateFrom = document.getElementById('date_from').value;
    const dateTo = document.getElementById('date_to').value;
    
    if (reportType && dateFrom && dateTo) {
        fetch(`/api/reports/preview?type=${reportType}&from=${dateFrom}&to=${dateTo}`)
            .then(response => response.json())
            .then(data => {
                displayDataPreview(data);
            })
            .catch(error => {
                console.error('Erreur lors du chargement de l\'aperçu:', error);
            });
    }
}

function displayDataPreview(data) {
    const container = document.getElementById('data_preview');
    let html = `
        <div class="row text-center">
            <div class="col-12 mb-2">
                <h6 class="text-primary">${data.total_records || 0}</h6>
                <small class="text-muted">Enregistrements trouvés</small>
            </div>
        </div>
    `;
    
    if (data.summary) {
        html += '<hr><div class="small">';
        Object.entries(data.summary).forEach(([key, value]) => {
            html += `<div class="d-flex justify-content-between mb-1">
                <span>${key}:</span>
                <strong>${value}</strong>
            </div>`;
        });
        html += '</div>';
    }
    
    container.innerHTML = html;
}

function loadRecentReports() {
    fetch('/api/reports/recent?limit=5')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('recent_reports');
            if (data.length === 0) {
                container.innerHTML = '<p class="text-muted">Aucun rapport récent</p>';
                return;
            }

            let html = '';
            data.forEach(report => {
                html += `
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <small><strong>${report.title}</strong></small><br>
                            <small class="text-muted">${report.created_at}</small>
                        </div>
                        <a href="/reports/${report.id}/download" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-download"></i>
                        </a>
                    </div>
                `;
            });
            
            container.innerHTML = html;
        })
        .catch(error => {
            console.error('Erreur lors du chargement des rapports récents:', error);
        });
}

function previewReport() {
    const formData = new FormData(document.getElementById('reportForm'));
    const params = new URLSearchParams(formData);
    window.open(`/reports/preview?${params.toString()}`, '_blank');
}
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>

