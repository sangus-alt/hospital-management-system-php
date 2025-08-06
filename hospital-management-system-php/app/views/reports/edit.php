<?php
$title = 'Modifier Rapport';
$pageTitle = 'Modifier Rapport';
$currentModule = 'reports';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Modifier le Rapport</h4>
                <small class="text-muted">Rapport #<?= $report['id'] ?? 'N/A' ?> - <?= htmlspecialchars($report['title'] ?? '') ?></small>
            </div>
            <div>
                <a href="/reports/view/<?= $report['id'] ?? '' ?>" class="btn btn-outline-info me-2">
                    <i class="fas fa-eye me-2"></i>
                    Voir
                </a>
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
                <h6 class="card-title mb-0">Informations du Rapport</h6>
            </div>
            <div class="card-body">
                <form id="reportEditForm" method="POST" action="/reports/update/<?= $report['id'] ?? '' ?>">
                    <input type="hidden" name="_method" value="PUT">
                    
                    <div class="row">
                        <!-- Titre du rapport -->
                        <div class="col-12 mb-3">
                            <label for="title" class="form-label">Titre du Rapport <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?= htmlspecialchars($report['title'] ?? '') ?>" required>
                        </div>

                        <!-- Type de rapport -->
                        <div class="col-md-6 mb-3">
                            <label for="report_type" class="form-label">Type de Rapport <span class="text-danger">*</span></label>
                            <select class="form-select" id="report_type" name="report_type" required>
                                <option value="">Sélectionner...</option>
                                <option value="PATIENT_SUMMARY" <?= ($report['report_type'] ?? '') === 'PATIENT_SUMMARY' ? 'selected' : '' ?>>Résumé Patient</option>
                                <option value="MEDICAL_REPORT" <?= ($report['report_type'] ?? '') === 'MEDICAL_REPORT' ? 'selected' : '' ?>>Rapport Médical</option>
                                <option value="LAB_REPORT" <?= ($report['report_type'] ?? '') === 'LAB_REPORT' ? 'selected' : '' ?>>Rapport de Laboratoire</option>
                                <option value="RADIOLOGY_REPORT" <?= ($report['report_type'] ?? '') === 'RADIOLOGY_REPORT' ? 'selected' : '' ?>>Rapport de Radiologie</option>
                                <option value="DISCHARGE_SUMMARY" <?= ($report['report_type'] ?? '') === 'DISCHARGE_SUMMARY' ? 'selected' : '' ?>>Résumé de Sortie</option>
                                <option value="CONSULTATION_REPORT" <?= ($report['report_type'] ?? '') === 'CONSULTATION_REPORT' ? 'selected' : '' ?>>Rapport de Consultation</option>
                                <option value="SURGERY_REPORT" <?= ($report['report_type'] ?? '') === 'SURGERY_REPORT' ? 'selected' : '' ?>>Rapport Opératoire</option>
                                <option value="FINANCIAL_REPORT" <?= ($report['report_type'] ?? '') === 'FINANCIAL_REPORT' ? 'selected' : '' ?>>Rapport Financier</option>
                                <option value="STATISTICAL_REPORT" <?= ($report['report_type'] ?? '') === 'STATISTICAL_REPORT' ? 'selected' : '' ?>>Rapport Statistique</option>
                            </select>
                        </div>

                        <!-- Patient (si applicable) -->
                        <div class="col-md-6 mb-3" id="patient_section">
                            <label for="patient_id" class="form-label">Patient</label>
                            <select class="form-select" id="patient_id" name="patient_id">
                                <option value="">Sélectionner un patient...</option>
                                <!-- Les patients seront chargés dynamiquement -->
                            </select>
                            <small class="text-muted">Laissez vide pour un rapport général</small>
                        </div>

                        <!-- Médecin auteur -->
                        <div class="col-md-6 mb-3">
                            <label for="doctor_name" class="form-label">Médecin Auteur <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="doctor_name" name="doctor_name" 
                                   value="<?= htmlspecialchars($report['doctor_name'] ?? '') ?>" required>
                        </div>

                        <!-- Service -->
                        <div class="col-md-6 mb-3">
                            <label for="department" class="form-label">Service</label>
                            <select class="form-select" id="department" name="department">
                                <option value="">Sélectionner...</option>
                                <option value="MEDICINE" <?= ($report['department'] ?? '') === 'MEDICINE' ? 'selected' : '' ?>>Médecine Interne</option>
                                <option value="SURGERY" <?= ($report['department'] ?? '') === 'SURGERY' ? 'selected' : '' ?>>Chirurgie</option>
                                <option value="PEDIATRICS" <?= ($report['department'] ?? '') === 'PEDIATRICS' ? 'selected' : '' ?>>Pédiatrie</option>
                                <option value="GYNECOLOGY" <?= ($report['department'] ?? '') === 'GYNECOLOGY' ? 'selected' : '' ?>>Gynécologie</option>
                                <option value="CARDIOLOGY" <?= ($report['department'] ?? '') === 'CARDIOLOGY' ? 'selected' : '' ?>>Cardiologie</option>
                                <option value="NEUROLOGY" <?= ($report['department'] ?? '') === 'NEUROLOGY' ? 'selected' : '' ?>>Neurologie</option>
                                <option value="ORTHOPEDICS" <?= ($report['department'] ?? '') === 'ORTHOPEDICS' ? 'selected' : '' ?>>Orthopédie</option>
                                <option value="LABORATORY" <?= ($report['department'] ?? '') === 'LABORATORY' ? 'selected' : '' ?>>Laboratoire</option>
                                <option value="RADIOLOGY" <?= ($report['department'] ?? '') === 'RADIOLOGY' ? 'selected' : '' ?>>Radiologie</option>
                                <option value="ADMINISTRATION" <?= ($report['department'] ?? '') === 'ADMINISTRATION' ? 'selected' : '' ?>>Administration</option>
                            </select>
                        </div>

                        <!-- Date du rapport -->
                        <div class="col-md-6 mb-3">
                            <label for="report_date" class="form-label">Date du Rapport <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="report_date" name="report_date" 
                                   value="<?= isset($report['report_date']) ? date('Y-m-d', strtotime($report['report_date'])) : '' ?>" required>
                        </div>

                        <!-- Période couverte -->
                        <div class="col-md-6 mb-3">
                            <label for="period_start" class="form-label">Début de Période</label>
                            <input type="date" class="form-control" id="period_start" name="period_start" 
                                   value="<?= isset($report['period_start']) ? date('Y-m-d', strtotime($report['period_start'])) : '' ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="period_end" class="form-label">Fin de Période</label>
                            <input type="date" class="form-control" id="period_end" name="period_end" 
                                   value="<?= isset($report['period_end']) ? date('Y-m-d', strtotime($report['period_end'])) : '' ?>">
                        </div>

                        <!-- Résumé -->
                        <div class="col-12 mb-3">
                            <label for="summary" class="form-label">Résumé</label>
                            <textarea class="form-control" id="summary" name="summary" rows="3"><?= htmlspecialchars($report['summary'] ?? '') ?></textarea>
                        </div>

                        <!-- Contenu principal -->
                        <div class="col-12 mb-3">
                            <label for="content" class="form-label">Contenu du Rapport <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="content" name="content" rows="15" required><?= htmlspecialchars($report['content'] ?? '') ?></textarea>
                        </div>

                        <!-- Conclusions -->
                        <div class="col-12 mb-3">
                            <label for="conclusions" class="form-label">Conclusions</label>
                            <textarea class="form-control" id="conclusions" name="conclusions" rows="4"><?= htmlspecialchars($report['conclusions'] ?? '') ?></textarea>
                        </div>

                        <!-- Recommandations -->
                        <div class="col-12 mb-3">
                            <label for="recommendations" class="form-label">Recommandations</label>
                            <textarea class="form-control" id="recommendations" name="recommendations" rows="3"><?= htmlspecialchars($report['recommendations'] ?? '') ?></textarea>
                        </div>

                        <!-- Statut -->
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="DRAFT" <?= ($report['status'] ?? '') === 'DRAFT' ? 'selected' : '' ?>>Brouillon</option>
                                <option value="PENDING_REVIEW" <?= ($report['status'] ?? '') === 'PENDING_REVIEW' ? 'selected' : '' ?>>En attente de révision</option>
                                <option value="REVIEWED" <?= ($report['status'] ?? '') === 'REVIEWED' ? 'selected' : '' ?>>Révisé</option>
                                <option value="APPROVED" <?= ($report['status'] ?? '') === 'APPROVED' ? 'selected' : '' ?>>Approuvé</option>
                                <option value="PUBLISHED" <?= ($report['status'] ?? '') === 'PUBLISHED' ? 'selected' : '' ?>>Publié</option>
                            </select>
                        </div>

                        <!-- Priorité -->
                        <div class="col-md-6 mb-3">
                            <label for="priority" class="form-label">Priorité</label>
                            <select class="form-select" id="priority" name="priority">
                                <option value="LOW" <?= ($report['priority'] ?? '') === 'LOW' ? 'selected' : '' ?>>Faible</option>
                                <option value="NORMAL" <?= ($report['priority'] ?? '') === 'NORMAL' ? 'selected' : '' ?>>Normale</option>
                                <option value="HIGH" <?= ($report['priority'] ?? '') === 'HIGH' ? 'selected' : '' ?>>Élevée</option>
                                <option value="URGENT" <?= ($report['priority'] ?? '') === 'URGENT' ? 'selected' : '' ?>>Urgente</option>
                            </select>
                        </div>

                        <!-- Mots-clés -->
                        <div class="col-12 mb-3">
                            <label for="keywords" class="form-label">Mots-clés</label>
                            <input type="text" class="form-control" id="keywords" name="keywords" 
                                   value="<?= htmlspecialchars($report['keywords'] ?? '') ?>" 
                                   placeholder="Séparez les mots-clés par des virgules">
                        </div>

                        <!-- Confidentialité -->
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_confidential" name="is_confidential" value="1"
                                       <?= !empty($report['is_confidential']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_confidential">
                                    Rapport confidentiel
                                </label>
                            </div>
                        </div>

                        <!-- Archivage automatique -->
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="auto_archive" name="auto_archive" value="1"
                                       <?= !empty($report['auto_archive']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="auto_archive">
                                    Archivage automatique
                                </label>
                            </div>
                        </div>

                        <!-- Notes internes -->
                        <div class="col-12 mb-3">
                            <label for="internal_notes" class="form-label">Notes Internes</label>
                            <textarea class="form-control" id="internal_notes" name="internal_notes" rows="2"><?= htmlspecialchars($report['internal_notes'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/reports/view/<?= $report['id'] ?? '' ?>" class="btn btn-secondary">Annuler</a>
                        <button type="submit" name="action" value="save_draft" class="btn btn-outline-primary">
                            <i class="fas fa-save me-2"></i>
                            Sauvegarder Brouillon
                        </button>
                        <button type="submit" name="action" value="update" class="btn btn-primary">
                            <i class="fas fa-check me-2"></i>
                            Mettre à Jour
                        </button>
                        <?php if (($report['status'] ?? '') === 'DRAFT'): ?>
                        <button type="submit" name="action" value="submit_review" class="btn btn-warning">
                            <i class="fas fa-paper-plane me-2"></i>
                            Soumettre pour Révision
                        </button>
                        <?php endif; ?>
                        <?php if (($report['status'] ?? '') === 'REVIEWED'): ?>
                        <button type="submit" name="action" value="approve" class="btn btn-success">
                            <i class="fas fa-check-circle me-2"></i>
                            Approuver
                        </button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Informations du rapport -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr>
                        <td class="text-muted">Créé le:</td>
                        <td><?= isset($report['created_at']) ? date('d/m/Y H:i', strtotime($report['created_at'])) : 'N/A' ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Modifié le:</td>
                        <td><?= isset($report['updated_at']) ? date('d/m/Y H:i', strtotime($report['updated_at'])) : 'N/A' ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Créé par:</td>
                        <td><?= htmlspecialchars($report['created_by'] ?? 'N/A') ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Taille:</td>
                        <td><?= number_format(strlen($report['content'] ?? ''), 0, ',', ' ') ?> caractères</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Patient associé -->
        <?php if (!empty($report['patient_id'])): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Patient Associé</h6>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-circle me-3">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <strong><?= htmlspecialchars($report['patient_name'] ?? 'N/A') ?></strong><br>
                        <small class="text-muted">ID: <?= htmlspecialchars($report['patient_id']) ?></small>
                    </div>
                </div>
                <hr>
                <a href="/patients/view/<?= $report['patient_id'] ?>" class="btn btn-sm btn-outline-primary w-100">
                    <i class="fas fa-user me-2"></i>
                    Voir le Dossier Patient
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- Actions rapides -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Actions Rapides</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-primary" onclick="previewReport()">
                        <i class="fas fa-eye me-2"></i>
                        Aperçu
                    </button>
                    <button type="button" class="btn btn-outline-secondary" onclick="printReport()">
                        <i class="fas fa-print me-2"></i>
                        Imprimer
                    </button>
                    <button type="button" class="btn btn-outline-info" onclick="exportReport()">
                        <i class="fas fa-download me-2"></i>
                        Exporter PDF
                    </button>
                    <button type="button" class="btn btn-outline-warning" onclick="duplicateReport()">
                        <i class="fas fa-copy me-2"></i>
                        Dupliquer
                    </button>
                </div>
            </div>
        </div>

        <!-- Aide -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Aide</h6>
            </div>
            <div class="card-body">
                <small class="text-muted">
                    <strong>Conseils:</strong><br>
                    • Utilisez un titre descriptif<br>
                    • Structurez le contenu avec des paragraphes<br>
                    • Ajoutez des conclusions claires<br>
                    • Vérifiez l'orthographe avant publication
                </small>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const reportType = document.getElementById('report_type');
    const patientSection = document.getElementById('patient_section');
    
    // Afficher/masquer la section patient selon le type de rapport
    reportType.addEventListener('change', function() {
        const patientTypes = ['PATIENT_SUMMARY', 'MEDICAL_REPORT', 'DISCHARGE_SUMMARY', 'CONSULTATION_REPORT', 'SURGERY_REPORT'];
        if (patientTypes.includes(this.value)) {
            patientSection.style.display = 'block';
            loadPatients();
        } else {
            patientSection.style.display = 'none';
        }
    });

    // Charger les patients si nécessaire
    if (reportType.value && ['PATIENT_SUMMARY', 'MEDICAL_REPORT', 'DISCHARGE_SUMMARY', 'CONSULTATION_REPORT', 'SURGERY_REPORT'].includes(reportType.value)) {
        loadPatients();
    }
});

function loadPatients() {
    fetch('/api/patients/search')
        .then(response => response.json())
        .then(data => {
            const patientSelect = document.getElementById('patient_id');
            const currentPatientId = '<?= $report['patient_id'] ?? '' ?>';
            
            patientSelect.innerHTML = '<option value="">Sélectionner un patient...</option>';
            
            data.forEach(patient => {
                const option = document.createElement('option');
                option.value = patient.id;
                option.textContent = `${patient.name} (ID: ${patient.id})`;
                if (patient.id == currentPatientId) {
                    option.selected = true;
                }
                patientSelect.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Erreur lors du chargement des patients:', error);
        });
}

function previewReport() {
    window.open(`/reports/preview/<?= $report['id'] ?? '' ?>`, '_blank');
}

function printReport() {
    window.open(`/reports/print/<?= $report['id'] ?? '' ?>`, '_blank');
}

function exportReport() {
    window.open(`/reports/export/<?= $report['id'] ?? '' ?>?format=pdf`, '_blank');
}

function duplicateReport() {
    if (confirm('Créer une copie de ce rapport ?')) {
        window.location.href = `/reports/create?duplicate=${<?= $report['id'] ?? '' ?>}`;
    }
}
</script>

<style>
.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
}
</style>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>

