<?php
$title = 'Gestion des Hospitalisations';
$pageTitle = 'Gestion des Hospitalisations';
$currentModule = 'hospitalization';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Gestion des Hospitalisations</h4>
                <small class="text-muted">Gérez les admissions, lits et services hospitaliers</small>
            </div>
            <div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#admitPatientModal">
                    <i class="fas fa-bed me-2"></i>
                    Nouvelle Admission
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
                        <h4 class="mb-0"><?= $stats['current_patients'] ?? 0 ?></h4>
                        <small>Patients hospitalisés</small>
                    </div>
                    <i class="fas fa-bed fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['available_beds'] ?? 0 ?></h4>
                        <small>Lits disponibles</small>
                    </div>
                    <i class="fas fa-check-circle fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['admissions_today'] ?? 0 ?></h4>
                        <small>Admissions aujourd'hui</small>
                    </div>
                    <i class="fas fa-user-plus fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['discharges_today'] ?? 0 ?></h4>
                        <small>Sorties aujourd'hui</small>
                    </div>
                    <i class="fas fa-sign-out-alt fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Onglets de navigation -->
<ul class="nav nav-tabs mb-4" id="hospitalizationTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="current-tab" data-bs-toggle="tab" data-bs-target="#current" type="button" role="tab">
            <i class="fas fa-bed me-2"></i>Hospitalisations Actuelles
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="beds-tab" data-bs-toggle="tab" data-bs-target="#beds" type="button" role="tab">
            <i class="fas fa-hospital me-2"></i>Gestion des Lits
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="wards-tab" data-bs-toggle="tab" data-bs-target="#wards" type="button" role="tab">
            <i class="fas fa-building me-2"></i>Services
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button" role="tab">
            <i class="fas fa-history me-2"></i>Historique
        </button>
    </li>
</ul>

<div class="tab-content" id="hospitalizationTabContent">
    <!-- Onglet Hospitalisations Actuelles -->
    <div class="tab-pane fade show active" id="current" role="tabpanel">
        <!-- Filtres -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label for="search" class="form-label">Rechercher</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Patient, lit..." value="<?= $_GET['search'] ?? '' ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="ward" class="form-label">Service</label>
                        <select class="form-select" id="ward" name="ward">
                            <option value="">Tous</option>
                            <?php foreach ($wards ?? [] as $ward): ?>
                                <option value="<?= $ward['id'] ?>" <?= ($_GET['ward'] ?? '') == $ward['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($ward['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="admission_type" class="form-label">Type d'admission</label>
                        <select class="form-select" id="admission_type" name="admission_type">
                            <option value="">Tous</option>
                            <option value="EMERGENCY" <?= ($_GET['admission_type'] ?? '') === 'EMERGENCY' ? 'selected' : '' ?>>Urgence</option>
                            <option value="SCHEDULED" <?= ($_GET['admission_type'] ?? '') === 'SCHEDULED' ? 'selected' : '' ?>>Programmée</option>
                            <option value="TRANSFER" <?= ($_GET['admission_type'] ?? '') === 'TRANSFER' ? 'selected' : '' ?>>Transfert</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="attending_doctor" class="form-label">Médecin</label>
                        <select class="form-select" id="attending_doctor" name="attending_doctor">
                            <option value="">Tous</option>
                            <?php foreach ($doctors ?? [] as $doctor): ?>
                                <option value="<?= $doctor['id'] ?>" <?= ($_GET['attending_doctor'] ?? '') == $doctor['id'] ? 'selected' : '' ?>>
                                    Dr. <?= htmlspecialchars($doctor['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="duration" class="form-label">Durée</label>
                        <select class="form-select" id="duration" name="duration">
                            <option value="">Toutes</option>
                            <option value="1-3" <?= ($_GET['duration'] ?? '') === '1-3' ? 'selected' : '' ?>>1-3 jours</option>
                            <option value="4-7" <?= ($_GET['duration'] ?? '') === '4-7' ? 'selected' : '' ?>>4-7 jours</option>
                            <option value="8+" <?= ($_GET['duration'] ?? '') === '8+' ? 'selected' : '' ?>>8+ jours</option>
                        </select>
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

        <!-- Liste des hospitalisations -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Lit/Service</th>
                                <th>Admission</th>
                                <th>Durée</th>
                                <th>Médecin</th>
                                <th>Diagnostic</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($currentHospitalizations)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-bed fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Aucune hospitalisation en cours</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($currentHospitalizations as $hospitalization): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle me-2">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <div>
                                                    <strong><?= htmlspecialchars($hospitalization['patient_name']) ?></strong>
                                                    <br><small class="text-muted">ID: <?= $hospitalization['patient_id'] ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <strong class="text-primary">Lit <?= $hospitalization['bed_number'] ?></strong>
                                            <br><small class="text-muted"><?= htmlspecialchars($hospitalization['ward_name']) ?></small>
                                        </td>
                                        <td>
                                            <strong><?= date('d/m/Y', strtotime($hospitalization['admission_date'])) ?></strong>
                                            <br><small class="text-muted"><?= date('H:i', strtotime($hospitalization['admission_date'])) ?></small>
                                            <br>
                                            <span class="badge bg-<?= $hospitalization['admission_type'] === 'EMERGENCY' ? 'danger' : ($hospitalization['admission_type'] === 'SCHEDULED' ? 'success' : 'info') ?>">
                                                <?= $hospitalization['admission_type'] === 'EMERGENCY' ? 'Urgence' : ($hospitalization['admission_type'] === 'SCHEDULED' ? 'Programmée' : 'Transfert') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php
                                            $admissionDate = new DateTime($hospitalization['admission_date']);
                                            $now = new DateTime();
                                            $duration = $now->diff($admissionDate);
                                            ?>
                                            <strong><?= $duration->days ?> jour<?= $duration->days > 1 ? 's' : '' ?></strong>
                                            <br><small class="text-muted"><?= $duration->h ?>h <?= $duration->i ?>min</small>
                                        </td>
                                        <td>
                                            <strong>Dr. <?= htmlspecialchars($hospitalization['attending_doctor'] ?? 'N/A') ?></strong>
                                            <?php if (!empty($hospitalization['department'])): ?>
                                                <br><small class="text-muted"><?= htmlspecialchars($hospitalization['department']) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?= htmlspecialchars($hospitalization['diagnosis'] ?? 'En cours') ?></strong>
                                            <?php if (!empty($hospitalization['condition'])): ?>
                                                <br><span class="badge bg-<?= $hospitalization['condition'] === 'STABLE' ? 'success' : ($hospitalization['condition'] === 'CRITICAL' ? 'danger' : 'warning') ?>">
                                                    <?= $hospitalization['condition'] === 'STABLE' ? 'Stable' : ($hospitalization['condition'] === 'CRITICAL' ? 'Critique' : 'Surveillance') ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-outline-primary" 
                                                        onclick="viewHospitalization(<?= $hospitalization['id'] ?>)"
                                                        title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-outline-warning" 
                                                        onclick="editHospitalization(<?= $hospitalization['id'] ?>)"
                                                        title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-outline-success" 
                                                        onclick="dischargePatient(<?= $hospitalization['id'] ?>)"
                                                        title="Sortie">
                                                    <i class="fas fa-sign-out-alt"></i>
                                                </button>
                                                <button type="button" class="btn btn-outline-info" 
                                                        onclick="transferPatient(<?= $hospitalization['id'] ?>)"
                                                        title="Transférer">
                                                    <i class="fas fa-exchange-alt"></i>
                                                </button>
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

    <!-- Onglet Gestion des Lits -->
    <div class="tab-pane fade" id="beds" role="tabpanel">
        <div class="row">
            <?php foreach ($wards ?? [] as $ward): ?>
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><?= htmlspecialchars($ward['name']) ?></h5>
                            <small class="text-muted"><?= $ward['description'] ?? '' ?></small>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <?php 
                                $wardBeds = array_filter($beds ?? [], function($bed) use ($ward) {
                                    return $bed['ward_id'] == $ward['id'];
                                });
                                ?>
                                <?php foreach ($wardBeds as $bed): ?>
                                    <div class="col-md-2 mb-3">
                                        <div class="card bed-card <?= $bed['status'] === 'AVAILABLE' ? 'border-success' : ($bed['status'] === 'OCCUPIED' ? 'border-danger' : 'border-warning') ?>">
                                            <div class="card-body text-center p-2">
                                                <h6 class="card-title mb-1">Lit <?= $bed['bed_number'] ?></h6>
                                                <span class="badge bg-<?= $bed['status'] === 'AVAILABLE' ? 'success' : ($bed['status'] === 'OCCUPIED' ? 'danger' : 'warning') ?>">
                                                    <?= $bed['status'] === 'AVAILABLE' ? 'Libre' : ($bed['status'] === 'OCCUPIED' ? 'Occupé' : 'Maintenance') ?>
                                                </span>
                                                <?php if ($bed['status'] === 'OCCUPIED' && !empty($bed['current_patient_name'])): ?>
                                                    <br><small class="text-muted"><?= htmlspecialchars($bed['current_patient_name']) ?></small>
                                                <?php endif; ?>
                                                <div class="mt-2">
                                                    <?php if ($bed['status'] === 'AVAILABLE'): ?>
                                                        <button class="btn btn-sm btn-outline-primary" onclick="assignBed(<?= $bed['id'] ?>)">
                                                            <i class="fas fa-user-plus"></i>
                                                        </button>
                                                    <?php elseif ($bed['status'] === 'OCCUPIED'): ?>
                                                        <button class="btn btn-sm btn-outline-info" onclick="viewBedDetails(<?= $bed['id'] ?>)">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                    <button class="btn btn-sm btn-outline-secondary" onclick="manageBed(<?= $bed['id'] ?>)">
                                                        <i class="fas fa-cog"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Onglet Services -->
    <div class="tab-pane fade" id="wards" role="tabpanel">
        <div class="row">
            <?php foreach ($wards ?? [] as $ward): ?>
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($ward['name']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($ward['description'] ?? '') ?></p>
                            <div class="row text-center">
                                <div class="col-4">
                                    <h6 class="text-primary"><?= $ward['total_beds'] ?? 0 ?></h6>
                                    <small>Total lits</small>
                                </div>
                                <div class="col-4">
                                    <h6 class="text-success"><?= $ward['available_beds'] ?? 0 ?></h6>
                                    <small>Disponibles</small>
                                </div>
                                <div class="col-4">
                                    <h6 class="text-danger"><?= $ward['occupied_beds'] ?? 0 ?></h6>
                                    <small>Occupés</small>
                                </div>
                            </div>
                            <div class="mt-3">
                                <div class="progress">
                                    <?php 
                                    $occupancyRate = $ward['total_beds'] > 0 ? ($ward['occupied_beds'] / $ward['total_beds']) * 100 : 0;
                                    ?>
                                    <div class="progress-bar bg-<?= $occupancyRate > 80 ? 'danger' : ($occupancyRate > 60 ? 'warning' : 'success') ?>" 
                                         style="width: <?= $occupancyRate ?>%">
                                        <?= round($occupancyRate) ?>%
                                    </div>
                                </div>
                                <small class="text-muted">Taux d'occupation</small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Onglet Historique -->
    <div class="tab-pane fade" id="history" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Admission</th>
                                <th>Sortie</th>
                                <th>Durée</th>
                                <th>Diagnostic</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($hospitalizations ?? [] as $hospitalization): ?>
                                <?php if (!empty($hospitalization['discharge_date'])): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($hospitalization['patient_name']) ?></td>
                                        <td><?= date('d/m/Y H:i', strtotime($hospitalization['admission_date'])) ?></td>
                                        <td><?= date('d/m/Y H:i', strtotime($hospitalization['discharge_date'])) ?></td>
                                        <td>
                                            <?php
                                            $admission = new DateTime($hospitalization['admission_date']);
                                            $discharge = new DateTime($hospitalization['discharge_date']);
                                            $duration = $discharge->diff($admission);
                                            echo $duration->days . ' jour' . ($duration->days > 1 ? 's' : '');
                                            ?>
                                        </td>
                                        <td><?= htmlspecialchars($hospitalization['diagnosis'] ?? 'N/A') ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" onclick="viewHospitalization(<?= $hospitalization['id'] ?>)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Admission Patient -->
<div class="modal fade" id="admitPatientModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-bed me-2"></i>
                    Nouvelle Admission
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="admitPatientForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="patient_id" class="form-label">Patient *</label>
                            <select class="form-select" id="patient_id" name="patient_id" required>
                                <option value="">Sélectionner un patient...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="bed_id" class="form-label">Lit *</label>
                            <select class="form-select" id="bed_id" name="bed_id" required>
                                <option value="">Sélectionner un lit...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="admission_date" class="form-label">Date d'admission *</label>
                            <input type="datetime-local" class="form-control" id="admission_date" name="admission_date" required>
                        </div>
                        <div class="col-md-6">
                            <label for="admission_type" class="form-label">Type d'admission *</label>
                            <select class="form-select" id="admission_type" name="admission_type" required>
                                <option value="">Sélectionner...</option>
                                <option value="EMERGENCY">Urgence</option>
                                <option value="SCHEDULED">Programmée</option>
                                <option value="TRANSFER">Transfert</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="attending_doctor" class="form-label">Médecin responsable</label>
                            <input type="text" class="form-control" id="attending_doctor" name="attending_doctor">
                        </div>
                        <div class="col-md-6">
                            <label for="condition" class="form-label">État du patient</label>
                            <select class="form-select" id="condition" name="condition">
                                <option value="">Sélectionner...</option>
                                <option value="STABLE">Stable</option>
                                <option value="MONITORING">Surveillance</option>
                                <option value="CRITICAL">Critique</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="diagnosis" class="form-label">Diagnostic</label>
                            <textarea class="form-control" id="diagnosis" name="diagnosis" rows="2"></textarea>
                        </div>
                        <div class="col-12">
                            <label for="admission_notes" class="form-label">Notes d'admission</label>
                            <textarea class="form-control" id="admission_notes" name="admission_notes" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Admettre le Patient
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Sortie Patient -->
<div class="modal fade" id="dischargePatientModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    Sortie de Patient
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="dischargePatientForm">
                <input type="hidden" id="discharge_hospitalization_id" name="hospitalization_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <strong>Patient:</strong> <span id="discharge_patient_name"></span><br>
                                <strong>Lit:</strong> <span id="discharge_bed_info"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="discharge_date" class="form-label">Date de sortie *</label>
                            <input type="datetime-local" class="form-control" id="discharge_date" name="discharge_date" required>
                        </div>
                        <div class="col-md-6">
                            <label for="discharge_by" class="form-label">Sortie autorisée par</label>
                            <input type="text" class="form-control" id="discharge_by" name="discharge_by">
                        </div>
                        <div class="col-12">
                            <label for="discharge_notes" class="form-label">Notes de sortie</label>
                            <textarea class="form-control" id="discharge_notes" name="discharge_notes" rows="3" 
                                      placeholder="Instructions post-hospitalisation, médicaments, suivi..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check me-2"></i>
                        Confirmer la Sortie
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
.bed-card {
    min-height: 120px;
}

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
function viewHospitalization(id) {
    window.location.href = `/hospitalization/view/${id}`;
}

function editHospitalization(id) {
    window.location.href = `/hospitalization/edit/${id}`;
}

function dischargePatient(id) {
    // Charger les détails de l'hospitalisation
    fetch(`/hospitalization/api/${id}`)
    .then(response => response.json())
    .then(hospitalization => {
        document.getElementById('discharge_hospitalization_id').value = hospitalization.id;
        document.getElementById('discharge_patient_name').textContent = hospitalization.patient_name;
        document.getElementById('discharge_bed_info').textContent = `Lit ${hospitalization.bed_number} - ${hospitalization.ward_name}`;
        
        // Définir la date de sortie à maintenant
        const now = new Date();
        document.getElementById('discharge_date').value = now.toISOString().slice(0, 16);
        
        const modal = new bootstrap.Modal(document.getElementById('dischargePatientModal'));
        modal.show();
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors du chargement des détails');
    });
}

function transferPatient(id) {
    window.location.href = `/hospitalization/transfer/${id}`;
}

function assignBed(bedId) {
    // Pré-sélectionner le lit dans le modal d'admission
    document.getElementById('bed_id').value = bedId;
    const modal = new bootstrap.Modal(document.getElementById('admitPatientModal'));
    modal.show();
}

function viewBedDetails(bedId) {
    window.location.href = `/hospitalization/bed/${bedId}`;
}

function manageBed(bedId) {
    window.location.href = `/hospitalization/bed/manage/${bedId}`;
}

// Chargement des données
document.addEventListener('DOMContentLoaded', function() {
    loadPatients();
    loadAvailableBeds();
    
    // Définir la date d'admission par défaut à maintenant
    const now = new Date();
    document.getElementById('admission_date').value = now.toISOString().slice(0, 16);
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

function loadAvailableBeds() {
    fetch('/hospitalization/api/available-beds')
    .then(response => response.json())
    .then(beds => {
        const select = document.getElementById('bed_id');
        select.innerHTML = '<option value="">Sélectionner un lit...</option>';
        
        beds.forEach(bed => {
            const option = document.createElement('option');
            option.value = bed.id;
            option.textContent = `Lit ${bed.bed_number} - ${bed.ward_name}`;
            select.appendChild(option);
        });
    })
    .catch(error => {
        console.error('Erreur lors du chargement des lits:', error);
    });
}

// Gestion des formulaires
document.getElementById('admitPatientForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    fetch('/hospitalization/admit', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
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
});

document.getElementById('dischargePatientForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    fetch('/hospitalization/discharge', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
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
});
</script>
<?php
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

