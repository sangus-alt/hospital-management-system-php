<?php
$title = 'Gestion des Certificats Médicaux';
$pageTitle = 'Gestion des Certificats Médicaux';
$currentModule = 'certificates';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Gestion des Certificats Médicaux</h4>
                <small class="text-muted">Créez et gérez les certificats médicaux et documents officiels</small>
            </div>
            <div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCertificateModal">
                    <i class="fas fa-certificate me-2"></i>
                    Nouveau Certificat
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
                        <h4 class="mb-0"><?= $stats['total_certificates'] ?? 0 ?></h4>
                        <small>Total certificats</small>
                    </div>
                    <i class="fas fa-certificate fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['issued_today'] ?? 0 ?></h4>
                        <small>Émis aujourd'hui</small>
                    </div>
                    <i class="fas fa-calendar-check fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['pending_validation'] ?? 0 ?></h4>
                        <small>En attente de validation</small>
                    </div>
                    <i class="fas fa-hourglass-half fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['expiring_soon'] ?? 0 ?></h4>
                        <small>Expirent bientôt</small>
                    </div>
                    <i class="fas fa-exclamation-triangle fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Onglets de navigation -->
<ul class="nav nav-tabs mb-4" id="certificatesTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="all-certificates-tab" data-bs-toggle="tab" data-bs-target="#all-certificates" type="button" role="tab">
            <i class="fas fa-list me-2"></i>Tous les Certificats
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="medical-tab" data-bs-toggle="tab" data-bs-target="#medical" type="button" role="tab">
            <i class="fas fa-user-md me-2"></i>Certificats Médicaux
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="sick-leave-tab" data-bs-toggle="tab" data-bs-target="#sick-leave" type="button" role="tab">
            <i class="fas fa-bed me-2"></i>Arrêts de Travail
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="fitness-tab" data-bs-toggle="tab" data-bs-target="#fitness" type="button" role="tab">
            <i class="fas fa-running me-2"></i>Aptitude Physique
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="templates-tab" data-bs-toggle="tab" data-bs-target="#templates" type="button" role="tab">
            <i class="fas fa-file-alt me-2"></i>Modèles
        </button>
    </li>
</ul>

<div class="tab-content" id="certificatesTabContent">
    <!-- Onglet Tous les Certificats -->
    <div class="tab-pane fade show active" id="all-certificates" role="tabpanel">
        <!-- Filtres -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label for="search" class="form-label">Rechercher</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Patient, N° certificat..." value="<?= $_GET['search'] ?? '' ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="certificate_type" class="form-label">Type</label>
                        <select class="form-select" id="certificate_type" name="certificate_type">
                            <option value="">Tous</option>
                            <option value="MEDICAL" <?= ($_GET['certificate_type'] ?? '') === 'MEDICAL' ? 'selected' : '' ?>>Médical</option>
                            <option value="SICK_LEAVE" <?= ($_GET['certificate_type'] ?? '') === 'SICK_LEAVE' ? 'selected' : '' ?>>Arrêt de travail</option>
                            <option value="FITNESS" <?= ($_GET['certificate_type'] ?? '') === 'FITNESS' ? 'selected' : '' ?>>Aptitude physique</option>
                            <option value="BIRTH" <?= ($_GET['certificate_type'] ?? '') === 'BIRTH' ? 'selected' : '' ?>>Naissance</option>
                            <option value="DEATH" <?= ($_GET['certificate_type'] ?? '') === 'DEATH' ? 'selected' : '' ?>>Décès</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="status" class="form-label">Statut</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">Tous</option>
                            <option value="DRAFT" <?= ($_GET['status'] ?? '') === 'DRAFT' ? 'selected' : '' ?>>Brouillon</option>
                            <option value="ISSUED" <?= ($_GET['status'] ?? '') === 'ISSUED' ? 'selected' : '' ?>>Émis</option>
                            <option value="VALIDATED" <?= ($_GET['status'] ?? '') === 'VALIDATED' ? 'selected' : '' ?>>Validé</option>
                            <option value="CANCELLED" <?= ($_GET['status'] ?? '') === 'CANCELLED' ? 'selected' : '' ?>>Annulé</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="date_from" class="form-label">Du</label>
                        <input type="date" class="form-control" id="date_from" name="date_from" 
                               value="<?= $_GET['date_from'] ?? '' ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="date_to" class="form-label">Au</label>
                        <input type="date" class="form-control" id="date_to" name="date_to" 
                               value="<?= $_GET['date_to'] ?? '' ?>">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Liste des certificats -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>N° Certificat</th>
                                <th>Patient</th>
                                <th>Type</th>
                                <th>Date d'émission</th>
                                <th>Médecin</th>
                                <th>Validité</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($certificates)): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="fas fa-certificate fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Aucun certificat trouvé</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($certificates as $certificate): ?>
                                    <tr>
                                        <td>
                                            <strong class="text-primary"><?= $certificate['certificate_number'] ?></strong>
                                            <br><small class="text-muted">ID: <?= $certificate['id'] ?></small>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle me-2">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <div>
                                                    <strong><?= htmlspecialchars($certificate['patient_name']) ?></strong>
                                                    <br><small class="text-muted">ID: <?= $certificate['patient_id'] ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php
                                            $typeIcons = [
                                                'MEDICAL' => 'fas fa-user-md',
                                                'SICK_LEAVE' => 'fas fa-bed',
                                                'FITNESS' => 'fas fa-running',
                                                'BIRTH' => 'fas fa-baby',
                                                'DEATH' => 'fas fa-cross'
                                            ];
                                            $typeLabels = [
                                                'MEDICAL' => 'Médical',
                                                'SICK_LEAVE' => 'Arrêt de travail',
                                                'FITNESS' => 'Aptitude physique',
                                                'BIRTH' => 'Naissance',
                                                'DEATH' => 'Décès'
                                            ];
                                            ?>
                                            <i class="<?= $typeIcons[$certificate['certificate_type']] ?? 'fas fa-certificate' ?> me-2"></i>
                                            <strong><?= $typeLabels[$certificate['certificate_type']] ?? $certificate['certificate_type'] ?></strong>
                                            <?php if (!empty($certificate['purpose'])): ?>
                                                <br><small class="text-muted"><?= htmlspecialchars($certificate['purpose']) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?= date('d/m/Y', strtotime($certificate['issue_date'])) ?></strong>
                                            <br><small class="text-muted"><?= date('H:i', strtotime($certificate['created_at'])) ?></small>
                                        </td>
                                        <td>
                                            <strong>Dr. <?= htmlspecialchars($certificate['doctor_name'] ?? 'N/A') ?></strong>
                                            <?php if (!empty($certificate['doctor_specialty'])): ?>
                                                <br><small class="text-muted"><?= htmlspecialchars($certificate['doctor_specialty']) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($certificate['valid_until'])): ?>
                                                <strong><?= date('d/m/Y', strtotime($certificate['valid_until'])) ?></strong>
                                                <?php
                                                $validUntil = strtotime($certificate['valid_until']);
                                                $now = time();
                                                $daysLeft = ceil(($validUntil - $now) / (24 * 60 * 60));
                                                ?>
                                                <?php if ($daysLeft < 0): ?>
                                                    <br><span class="badge bg-danger">Expiré</span>
                                                <?php elseif ($daysLeft <= 7): ?>
                                                    <br><span class="badge bg-warning">Expire dans <?= $daysLeft ?> jour<?= $daysLeft > 1 ? 's' : '' ?></span>
                                                <?php else: ?>
                                                    <br><small class="text-muted"><?= $daysLeft ?> jours restants</small>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="text-muted">Permanent</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            $statusColors = [
                                                'DRAFT' => 'secondary',
                                                'ISSUED' => 'primary',
                                                'VALIDATED' => 'success',
                                                'CANCELLED' => 'danger'
                                            ];
                                            $statusLabels = [
                                                'DRAFT' => 'Brouillon',
                                                'ISSUED' => 'Émis',
                                                'VALIDATED' => 'Validé',
                                                'CANCELLED' => 'Annulé'
                                            ];
                                            ?>
                                            <span class="badge bg-<?= $statusColors[$certificate['status']] ?? 'secondary' ?>">
                                                <?= $statusLabels[$certificate['status']] ?? $certificate['status'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-outline-primary" 
                                                        onclick="viewCertificate(<?= $certificate['id'] ?>)"
                                                        title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <?php if ($certificate['status'] !== 'CANCELLED'): ?>
                                                    <button type="button" class="btn btn-outline-info" 
                                                            onclick="downloadPDF(<?= $certificate['id'] ?>)"
                                                            title="Télécharger PDF">
                                                        <i class="fas fa-download"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-outline-secondary" 
                                                            onclick="printCertificate(<?= $certificate['id'] ?>)"
                                                            title="Imprimer">
                                                        <i class="fas fa-print"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <?php if ($certificate['status'] === 'DRAFT'): ?>
                                                    <button type="button" class="btn btn-outline-warning" 
                                                            onclick="editCertificate(<?= $certificate['id'] ?>)"
                                                            title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <?php if ($certificate['status'] === 'ISSUED'): ?>
                                                    <button type="button" class="btn btn-outline-success" 
                                                            onclick="validateCertificate(<?= $certificate['id'] ?>)"
                                                            title="Valider">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <?php if ($certificate['status'] !== 'CANCELLED'): ?>
                                                    <button type="button" class="btn btn-outline-danger" 
                                                            onclick="cancelCertificate(<?= $certificate['id'] ?>)"
                                                            title="Annuler">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Onglet Certificats Médicaux -->
    <div class="tab-pane fade" id="medical" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <h5>Certificats Médicaux</h5>
                <p class="text-muted">Certificats attestant de l'état de santé du patient</p>
                <!-- Contenu spécifique aux certificats médicaux -->
            </div>
        </div>
    </div>

    <!-- Onglet Arrêts de Travail -->
    <div class="tab-pane fade" id="sick-leave" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <h5>Arrêts de Travail</h5>
                <p class="text-muted">Certificats d'incapacité temporaire de travail</p>
                <!-- Contenu spécifique aux arrêts de travail -->
            </div>
        </div>
    </div>

    <!-- Onglet Aptitude Physique -->
    <div class="tab-pane fade" id="fitness" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <h5>Certificats d'Aptitude Physique</h5>
                <p class="text-muted">Certificats d'aptitude pour activités sportives ou professionnelles</p>
                <!-- Contenu spécifique aux certificats d'aptitude -->
            </div>
        </div>
    </div>

    <!-- Onglet Modèles -->
    <div class="tab-pane fade" id="templates" role="tabpanel">
        <div class="row">
            <?php foreach ($certificateTemplates ?? [] as $template): ?>
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title"><?= htmlspecialchars($template['name']) ?></h6>
                            <p class="card-text"><?= htmlspecialchars($template['description']) ?></p>
                            <div class="d-flex justify-content-between">
                                <span class="badge bg-primary"><?= $template['certificate_type'] ?></span>
                                <button class="btn btn-sm btn-outline-primary" onclick="useTemplate(<?= $template['id'] ?>)">
                                    <i class="fas fa-plus me-1"></i>Utiliser
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Modal Création Certificat -->
<div class="modal fade" id="createCertificateModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-certificate me-2"></i>
                    Nouveau Certificat Médical
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createCertificateForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="patient_id" class="form-label">Patient *</label>
                            <select class="form-select" id="patient_id" name="patient_id" required>
                                <option value="">Sélectionner un patient...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="certificate_type" class="form-label">Type de certificat *</label>
                            <select class="form-select" id="certificate_type" name="certificate_type" required>
                                <option value="">Sélectionner...</option>
                                <option value="MEDICAL">Certificat médical</option>
                                <option value="SICK_LEAVE">Arrêt de travail</option>
                                <option value="FITNESS">Aptitude physique</option>
                                <option value="BIRTH">Certificat de naissance</option>
                                <option value="DEATH">Certificat de décès</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="issue_date" class="form-label">Date d'émission *</label>
                            <input type="date" class="form-control" id="issue_date" name="issue_date" required>
                        </div>
                        <div class="col-md-6">
                            <label for="valid_until" class="form-label">Valide jusqu'au</label>
                            <input type="date" class="form-control" id="valid_until" name="valid_until">
                        </div>
                        <div class="col-md-6">
                            <label for="doctor_id" class="form-label">Médecin *</label>
                            <select class="form-select" id="doctor_id" name="doctor_id" required>
                                <option value="">Sélectionner un médecin...</option>
                                <?php foreach ($doctors ?? [] as $doctor): ?>
                                    <option value="<?= $doctor['id'] ?>">Dr. <?= htmlspecialchars($doctor['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="purpose" class="form-label">Objet/Motif</label>
                            <input type="text" class="form-control" id="purpose" name="purpose" 
                                   placeholder="Ex: Sport, Travail, Voyage...">
                        </div>
                        
                        <!-- Champs spécifiques selon le type -->
                        <div class="col-12" id="sick_leave_fields" style="display: none;">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="sick_leave_start" class="form-label">Début de l'arrêt</label>
                                    <input type="date" class="form-control" id="sick_leave_start" name="sick_leave_start">
                                </div>
                                <div class="col-md-6">
                                    <label for="sick_leave_end" class="form-label">Fin de l'arrêt</label>
                                    <input type="date" class="form-control" id="sick_leave_end" name="sick_leave_end">
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="work_accident" name="work_accident">
                                        <label class="form-check-label" for="work_accident">
                                            Accident du travail
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <label for="medical_findings" class="form-label">Constatations médicales</label>
                            <textarea class="form-control" id="medical_findings" name="medical_findings" rows="3" 
                                      placeholder="Décrivez les constatations médicales..."></textarea>
                        </div>
                        <div class="col-12">
                            <label for="recommendations" class="form-label">Recommandations</label>
                            <textarea class="form-control" id="recommendations" name="recommendations" rows="2" 
                                      placeholder="Recommandations médicales..."></textarea>
                        </div>
                        <div class="col-12">
                            <label for="restrictions" class="form-label">Restrictions/Limitations</label>
                            <textarea class="form-control" id="restrictions" name="restrictions" rows="2" 
                                      placeholder="Restrictions d'activité..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Créer le Certificat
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
<style>
.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 16px;
}
</style>

<script>
// Fonctions principales
function viewCertificate(id) {
    window.location.href = `/certificates/view/${id}`;
}

function editCertificate(id) {
    window.location.href = `/certificates/edit/${id}`;
}

function downloadPDF(id) {
    window.open(`/certificates/pdf/${id}`, '_blank');
}

function printCertificate(id) {
    window.open(`/certificates/print/${id}`, '_blank');
}

function validateCertificate(id) {
    if (confirm('Valider ce certificat ? Cette action est irréversible.')) {
        fetch(`/certificates/validate/${id}`, {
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

function cancelCertificate(id) {
    const reason = prompt('Motif d\'annulation:');
    if (reason) {
        fetch(`/certificates/cancel/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ reason: reason })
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

function useTemplate(templateId) {
    // Pré-remplir le formulaire avec le modèle
    fetch(`/certificates/template/${templateId}`)
    .then(response => response.json())
    .then(template => {
        document.getElementById('certificate_type').value = template.certificate_type;
        document.getElementById('purpose').value = template.default_purpose || '';
        
        // Déclencher l'événement change pour afficher les champs spécifiques
        document.getElementById('certificate_type').dispatchEvent(new Event('change'));
        
        const modal = new bootstrap.Modal(document.getElementById('createCertificateModal'));
        modal.show();
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors du chargement du modèle');
    });
}

// Gestion des champs conditionnels
document.getElementById('certificate_type').addEventListener('change', function() {
    const sickLeaveFields = document.getElementById('sick_leave_fields');
    
    if (this.value === 'SICK_LEAVE') {
        sickLeaveFields.style.display = 'block';
        document.getElementById('sick_leave_start').required = true;
        document.getElementById('sick_leave_end').required = true;
    } else {
        sickLeaveFields.style.display = 'none';
        document.getElementById('sick_leave_start').required = false;
        document.getElementById('sick_leave_end').required = false;
    }
});

// Chargement des données
document.addEventListener('DOMContentLoaded', function() {
    loadPatients();
    
    // Définir la date d'émission par défaut à aujourd'hui
    document.getElementById('issue_date').value = new Date().toISOString().split('T')[0];
});

function loadPatients() {
    fetch('/patients/api/list')
    .then(response => response.json())
    .then(patients => {
        const select = document.getElementById('patient_id');
        select.innerHTML = '<option value="">Sélectionner un patient...</option>';
        
        patients.forEach(patient => {
            const option = document.createElement('option');
            option.value = patient.id;
            option.textContent = `${patient.first_name} ${patient.last_name} (${patient.unique_id})`;
            select.appendChild(option);
        });
    })
    .catch(error => {
        console.error('Erreur lors du chargement des patients:', error);
    });
}

// Gestion du formulaire de création
document.getElementById('createCertificateForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    // Validation spécifique pour les arrêts de travail
    if (data.certificate_type === 'SICK_LEAVE') {
        if (!data.sick_leave_start || !data.sick_leave_end) {
            alert('Veuillez spécifier les dates de début et fin d\'arrêt');
            return;
        }
        
        if (new Date(data.sick_leave_start) > new Date(data.sick_leave_end)) {
            alert('La date de début ne peut pas être postérieure à la date de fin');
            return;
        }
    }
    
    fetch('/certificates/create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert(`Certificat créé avec succès!\nNuméro: ${result.certificate.certificate_number}`);
            location.reload();
        } else {
            alert('Erreur: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue');
    });
});

// Calcul automatique de la durée d'arrêt
document.getElementById('sick_leave_start').addEventListener('change', calculateSickLeaveDuration);
document.getElementById('sick_leave_end').addEventListener('change', calculateSickLeaveDuration);

function calculateSickLeaveDuration() {
    const startDate = document.getElementById('sick_leave_start').value;
    const endDate = document.getElementById('sick_leave_end').value;
    
    if (startDate && endDate) {
        const start = new Date(startDate);
        const end = new Date(endDate);
        const diffTime = Math.abs(end - start);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1; // +1 pour inclure le jour de début
        
        // Afficher la durée quelque part (vous pouvez ajouter un champ pour cela)
        console.log(`Durée de l'arrêt: ${diffDays} jour(s)`);
    }
}
</script>
<?php
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

