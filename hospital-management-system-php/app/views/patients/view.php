<?php
$title = 'Dossier Patient - ' . ($patient['first_name'] ?? '') . ' ' . ($patient['last_name'] ?? '');
$pageTitle = 'Dossier Patient';
$currentModule = 'patients';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Dossier Patient</h4>
                <small class="text-muted">Informations complètes du patient</small>
            </div>
            <div>
                <a href="/patients" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                </a>
                <button type="button" class="btn btn-primary" onclick="editPatient(<?= $patient['id'] ?? 0 ?>)">
                    <i class="fas fa-edit me-2"></i>Modifier
                </button>
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#newConsultationModal">
                    <i class="fas fa-stethoscope me-2"></i>Nouvelle Consultation
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Informations principales du patient -->
<div class="row mb-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="avatar-circle mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                    <i class="fas fa-user"></i>
                </div>
                <h4><?= htmlspecialchars(($patient['first_name'] ?? '') . ' ' . ($patient['last_name'] ?? '')) ?></h4>
                <p class="text-muted mb-2">ID: <?= $patient['unique_id'] ?? $patient['id'] ?? 'N/A' ?></p>
                
                <div class="row text-center">
                    <div class="col-4">
                        <strong><?= $patient['age'] ?? 'N/A' ?></strong>
                        <br><small class="text-muted">Âge</small>
                    </div>
                    <div class="col-4">
                        <strong><?= $patient['gender'] === 'M' ? 'Homme' : ($patient['gender'] === 'F' ? 'Femme' : 'N/A') ?></strong>
                        <br><small class="text-muted">Sexe</small>
                    </div>
                    <div class="col-4">
                        <strong><?= $patient['blood_type'] ?? 'N/A' ?></strong>
                        <br><small class="text-muted">Groupe sanguin</small>
                    </div>
                </div>
                
                <hr>
                
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary" onclick="printPatientCard(<?= $patient['id'] ?? 0 ?>)">
                        <i class="fas fa-print me-2"></i>Imprimer Carte
                    </button>
                    <button class="btn btn-outline-info" onclick="exportPatientData(<?= $patient['id'] ?? 0 ?>)">
                        <i class="fas fa-download me-2"></i>Exporter Dossier
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <!-- Onglets d'informations -->
        <ul class="nav nav-tabs mb-3" id="patientTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">
                    <i class="fas fa-info-circle me-2"></i>Informations
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="medical-tab" data-bs-toggle="tab" data-bs-target="#medical" type="button" role="tab">
                    <i class="fas fa-heartbeat me-2"></i>Médical
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="consultations-tab" data-bs-toggle="tab" data-bs-target="#consultations" type="button" role="tab">
                    <i class="fas fa-stethoscope me-2"></i>Consultations
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="insurance-tab" data-bs-toggle="tab" data-bs-target="#insurance" type="button" role="tab">
                    <i class="fas fa-shield-alt me-2"></i>Assurance
                </button>
            </li>
        </ul>
        
        <div class="tab-content" id="patientTabContent">
            <!-- Onglet Informations -->
            <div class="tab-pane fade show active" id="info" role="tabpanel">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted">Informations personnelles</h6>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td><strong>Nom complet:</strong></td>
                                        <td><?= htmlspecialchars(($patient['first_name'] ?? '') . ' ' . ($patient['last_name'] ?? '')) ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Date de naissance:</strong></td>
                                        <td><?= $patient['date_of_birth'] ? date('d/m/Y', strtotime($patient['date_of_birth'])) : 'N/A' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Lieu de naissance:</strong></td>
                                        <td><?= htmlspecialchars($patient['place_of_birth'] ?? 'N/A') ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Nationalité:</strong></td>
                                        <td><?= htmlspecialchars($patient['nationality'] ?? 'N/A') ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Profession:</strong></td>
                                        <td><?= htmlspecialchars($patient['occupation'] ?? 'N/A') ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>État civil:</strong></td>
                                        <td><?= htmlspecialchars($patient['marital_status'] ?? 'N/A') ?></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Contact</h6>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td><strong>Téléphone:</strong></td>
                                        <td><?= htmlspecialchars($patient['phone'] ?? 'N/A') ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td><?= htmlspecialchars($patient['email'] ?? 'N/A') ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Adresse:</strong></td>
                                        <td><?= htmlspecialchars($patient['address'] ?? 'N/A') ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Ville:</strong></td>
                                        <td><?= htmlspecialchars($patient['city'] ?? 'N/A') ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Code postal:</strong></td>
                                        <td><?= htmlspecialchars($patient['postal_code'] ?? 'N/A') ?></td>
                                    </tr>
                                </table>
                                
                                <h6 class="text-muted mt-3">Contact d'urgence</h6>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td><strong>Nom:</strong></td>
                                        <td><?= htmlspecialchars($patient['emergency_contact_name'] ?? 'N/A') ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Relation:</strong></td>
                                        <td><?= htmlspecialchars($patient['emergency_contact_relationship'] ?? 'N/A') ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Téléphone:</strong></td>
                                        <td><?= htmlspecialchars($patient['emergency_contact_phone'] ?? 'N/A') ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Onglet Médical -->
            <div class="tab-pane fade" id="medical" role="tabpanel">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted">Antécédents médicaux</h6>
                                <div class="mb-3">
                                    <?php if (!empty($patient['medical_history'])): ?>
                                        <p><?= nl2br(htmlspecialchars($patient['medical_history'])) ?></p>
                                    <?php else: ?>
                                        <p class="text-muted">Aucun antécédent médical renseigné</p>
                                    <?php endif; ?>
                                </div>
                                
                                <h6 class="text-muted">Allergies</h6>
                                <div class="mb-3">
                                    <?php if (!empty($patient['allergies'])): ?>
                                        <p><?= nl2br(htmlspecialchars($patient['allergies'])) ?></p>
                                    <?php else: ?>
                                        <p class="text-muted">Aucune allergie connue</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Traitements en cours</h6>
                                <div class="mb-3">
                                    <?php if (!empty($patient['current_medications'])): ?>
                                        <p><?= nl2br(htmlspecialchars($patient['current_medications'])) ?></p>
                                    <?php else: ?>
                                        <p class="text-muted">Aucun traitement en cours</p>
                                    <?php endif; ?>
                                </div>
                                
                                <h6 class="text-muted">Notes médicales</h6>
                                <div class="mb-3">
                                    <?php if (!empty($patient['medical_notes'])): ?>
                                        <p><?= nl2br(htmlspecialchars($patient['medical_notes'])) ?></p>
                                    <?php else: ?>
                                        <p class="text-muted">Aucune note médicale</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Onglet Consultations -->
            <div class="tab-pane fade" id="consultations" role="tabpanel">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Historique des consultations</h6>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#newConsultationModal">
                            <i class="fas fa-plus me-1"></i>Nouvelle consultation
                        </button>
                    </div>
                    <div class="card-body">
                        <?php if (empty($consultations)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-stethoscope fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucune consultation enregistrée</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Médecin</th>
                                            <th>Type</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($consultations as $consultation): ?>
                                            <tr>
                                                <td>
                                                    <strong><?= date('d/m/Y', strtotime($consultation['consultation_date'])) ?></strong>
                                                    <br><small class="text-muted"><?= date('H:i', strtotime($consultation['start_time'])) ?></small>
                                                </td>
                                                <td>Dr. <?= htmlspecialchars($consultation['doctor_name'] ?? 'N/A') ?></td>
                                                <td><?= htmlspecialchars($consultation['consultation_type'] ?? 'Consultation') ?></td>
                                                <td>
                                                    <span class="badge bg-<?= $consultation['status'] === 'COMPLETED' ? 'success' : 'warning' ?>">
                                                        <?= $consultation['status'] === 'COMPLETED' ? 'Terminée' : 'En cours' ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary" onclick="viewConsultation(<?= $consultation['id'] ?>)">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Onglet Assurance -->
            <div class="tab-pane fade" id="insurance" role="tabpanel">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Informations d'assurance</h6>
                        <button class="btn btn-sm btn-primary" onclick="addInsurance(<?= $patient['id'] ?? 0 ?>)">
                            <i class="fas fa-plus me-1"></i>Ajouter assurance
                        </button>
                    </div>
                    <div class="card-body">
                        <?php if (empty($patientInsurances)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-shield-alt fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucune assurance enregistrée</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($patientInsurances as $insurance): ?>
                                <div class="border rounded p-3 mb-3">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <h6><?= htmlspecialchars($insurance['insurance_name']) ?></h6>
                                            <p class="mb-1"><strong>N° Police:</strong> <?= htmlspecialchars($insurance['policy_number']) ?></p>
                                            <p class="mb-1"><strong>Couverture:</strong> <?= $insurance['coverage_percentage'] ?>%</p>
                                            <p class="mb-0"><strong>Validité:</strong> 
                                                <?= date('d/m/Y', strtotime($insurance['valid_from'])) ?> - 
                                                <?= date('d/m/Y', strtotime($insurance['valid_until'])) ?>
                                            </p>
                                        </div>
                                        <div class="col-md-4 text-end">
                                            <span class="badge bg-<?= strtotime($insurance['valid_until']) > time() ? 'success' : 'danger' ?> mb-2">
                                                <?= strtotime($insurance['valid_until']) > time() ? 'Active' : 'Expirée' ?>
                                            </span>
                                            <br>
                                            <button class="btn btn-sm btn-outline-primary" onclick="editInsurance(<?= $insurance['id'] ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Nouvelle Consultation -->
<div class="modal fade" id="newConsultationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-stethoscope me-2"></i>
                    Nouvelle Consultation
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="newConsultationForm">
                <input type="hidden" name="patient_id" value="<?= $patient['id'] ?? 0 ?>">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="consultation_date" class="form-label">Date de consultation *</label>
                            <input type="date" class="form-control" id="consultation_date" name="consultation_date" required>
                        </div>
                        <div class="col-md-6">
                            <label for="start_time" class="form-label">Heure *</label>
                            <input type="time" class="form-control" id="start_time" name="start_time" required>
                        </div>
                        <div class="col-12">
                            <label for="doctor_id" class="form-label">Médecin *</label>
                            <select class="form-select" id="doctor_id" name="doctor_id" required>
                                <option value="">Sélectionner un médecin...</option>
                                <?php foreach ($doctors ?? [] as $doctor): ?>
                                    <option value="<?= $doctor['id'] ?>">Dr. <?= htmlspecialchars($doctor['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="consultation_type" class="form-label">Type de consultation</label>
                            <select class="form-select" id="consultation_type" name="consultation_type">
                                <option value="CONSULTATION">Consultation générale</option>
                                <option value="FOLLOW_UP">Suivi</option>
                                <option value="EMERGENCY">Urgence</option>
                                <option value="SPECIALIST">Spécialiste</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="reason" class="form-label">Motif de consultation</label>
                            <textarea class="form-control" id="reason" name="reason" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Programmer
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
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    border-radius: 50%;
}
</style>

<script>
// Fonctions principales
function editPatient(patientId) {
    window.location.href = `/patients/edit/${patientId}`;
}

function printPatientCard(patientId) {
    window.open(`/patients/card/${patientId}`, '_blank');
}

function exportPatientData(patientId) {
    window.open(`/patients/export/${patientId}`, '_blank');
}

function viewConsultation(consultationId) {
    window.location.href = `/consultations/view/${consultationId}`;
}

function addInsurance(patientId) {
    window.location.href = `/patients/${patientId}/insurance/add`;
}

function editInsurance(insuranceId) {
    window.location.href = `/insurance/edit/${insuranceId}`;
}

// Gestion du formulaire de consultation
document.getElementById('newConsultationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    fetch('/consultations/create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert('Consultation programmée avec succès!');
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

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    // Définir la date par défaut à aujourd'hui
    document.getElementById('consultation_date').value = new Date().toISOString().split('T')[0];
});
</script>
<?php
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

