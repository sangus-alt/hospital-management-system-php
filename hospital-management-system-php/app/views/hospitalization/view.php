<?php
$title = 'Détails Admission - Hospitalisation';
$pageTitle = 'Détails Admission - Hospitalisation';
$currentModule = 'hospitalization';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Admission #<?= $admission['id'] ?? 'N/A' ?></h4>
                <small class="text-muted">
                    Patient: <?= htmlspecialchars($admission['patient_name'] ?? '') ?> • 
                    Admis le <?= isset($admission['admission_date']) ? date('d/m/Y à H:i', strtotime($admission['admission_date'])) : 'N/A' ?>
                </small>
            </div>
            <div>
                <a href="/hospitalization/edit/<?= $admission['id'] ?? '' ?>" class="btn btn-outline-primary me-2">
                    <i class="fas fa-edit me-2"></i>
                    Modifier
                </a>
                <a href="/hospitalization" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Retour
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Statut et alertes -->
<div class="row mb-4">
    <div class="col-12">
        <?php
        $statusColors = [
            'ADMITTED' => 'success',
            'PENDING' => 'warning',
            'TRANSFERRED' => 'info',
            'DISCHARGED' => 'secondary'
        ];
        $statusLabels = [
            'ADMITTED' => 'Admis',
            'PENDING' => 'En attente',
            'TRANSFERRED' => 'Transféré',
            'DISCHARGED' => 'Sorti'
        ];
        $currentStatus = $admission['status'] ?? 'PENDING';
        ?>
        
        <div class="alert alert-<?= $statusColors[$currentStatus] ?? 'secondary' ?> d-flex align-items-center">
            <i class="fas fa-info-circle me-2"></i>
            <div class="flex-grow-1">
                <strong>Statut: <?= $statusLabels[$currentStatus] ?? $currentStatus ?></strong>
                <?php if ($currentStatus === 'ADMITTED'): ?>
                    <br><small>Patient hospitalisé dans le service <?= htmlspecialchars($admission['department'] ?? 'N/A') ?> - Lit <?= htmlspecialchars($admission['current_bed'] ?? 'N/A') ?></small>
                <?php elseif ($currentStatus === 'DISCHARGED'): ?>
                    <br><small>Patient sorti le <?= isset($admission['discharge_date']) ? date('d/m/Y à H:i', strtotime($admission['discharge_date'])) : 'N/A' ?></small>
                <?php elseif ($currentStatus === 'TRANSFERRED'): ?>
                    <br><small>Patient transféré vers un autre service</small>
                <?php endif; ?>
            </div>
            <?php if ($currentStatus === 'ADMITTED'): ?>
            <div>
                <button type="button" class="btn btn-outline-light btn-sm me-2" onclick="transferPatient()">
                    <i class="fas fa-exchange-alt me-1"></i>Transférer
                </button>
                <button type="button" class="btn btn-outline-light btn-sm" onclick="dischargePatient()">
                    <i class="fas fa-sign-out-alt me-1"></i>Sortir
                </button>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Informations générales -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations d'Admission</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <td class="text-muted" style="width: 40%;">Médecin responsable:</td>
                                <td><strong><?= htmlspecialchars($admission['attending_doctor'] ?? 'N/A') ?></strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Service:</td>
                                <td>
                                    <?php
                                    $departments = [
                                        'MEDICINE' => 'Médecine Interne',
                                        'SURGERY' => 'Chirurgie',
                                        'PEDIATRICS' => 'Pédiatrie',
                                        'GYNECOLOGY' => 'Gynécologie',
                                        'CARDIOLOGY' => 'Cardiologie',
                                        'NEUROLOGY' => 'Neurologie',
                                        'ORTHOPEDICS' => 'Orthopédie',
                                        'ICU' => 'Soins Intensifs',
                                        'EMERGENCY' => 'Urgences'
                                    ];
                                    echo $departments[$admission['department'] ?? ''] ?? ($admission['department'] ?? 'N/A');
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Lit:</td>
                                <td><strong><?= htmlspecialchars($admission['current_bed'] ?? 'N/A') ?></strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Type d'admission:</td>
                                <td>
                                    <?php
                                    $admissionTypes = [
                                        'EMERGENCY' => '<span class="badge bg-danger">Urgence</span>',
                                        'SCHEDULED' => '<span class="badge bg-primary">Programmée</span>',
                                        'TRANSFER' => '<span class="badge bg-warning">Transfert</span>',
                                        'READMISSION' => '<span class="badge bg-info">Réadmission</span>'
                                    ];
                                    echo $admissionTypes[$admission['admission_type'] ?? 'SCHEDULED'] ?? '<span class="badge bg-secondary">Non défini</span>';
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <td class="text-muted" style="width: 40%;">Date d'admission:</td>
                                <td><?= isset($admission['admission_date']) ? date('d/m/Y à H:i', strtotime($admission['admission_date'])) : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Durée estimée:</td>
                                <td><?= $admission['estimated_duration'] ?? 'N/A' ?> jour(s)</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Assurance:</td>
                                <td><?= htmlspecialchars($admission['insurance'] ?? 'Aucune') ?></td>
                            </tr>
                            <?php if ($currentStatus === 'DISCHARGED'): ?>
                            <tr>
                                <td class="text-muted">Date de sortie:</td>
                                <td><?= isset($admission['discharge_date']) ? date('d/m/Y à H:i', strtotime($admission['discharge_date'])) : 'N/A' ?></td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Diagnostic et motif -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Diagnostic et Motif d'Hospitalisation</h6>
            </div>
            <div class="card-body">
                <h6 class="text-primary">Diagnostic d'admission</h6>
                <p><?= nl2br(htmlspecialchars($admission['admission_diagnosis'] ?? 'Aucun diagnostic fourni')) ?></p>
                
                <?php if (!empty($admission['reason'])): ?>
                <hr>
                <h6 class="text-primary">Motif d'hospitalisation</h6>
                <p><?= nl2br(htmlspecialchars($admission['reason'])) ?></p>
                <?php endif; ?>

                <?php if ($currentStatus === 'DISCHARGED' && !empty($admission['discharge_diagnosis'])): ?>
                <hr>
                <h6 class="text-success">Diagnostic de sortie</h6>
                <p><?= nl2br(htmlspecialchars($admission['discharge_diagnosis'])) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Antécédents et allergies -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Antécédents Médicaux et Allergies</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h6 class="text-muted">Antécédents médicaux</h6>
                        <p><?= nl2br(htmlspecialchars($admission['medical_history'] ?? 'Aucun antécédent signalé')) ?></p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="text-muted">Allergies</h6>
                        <?php if (!empty($admission['allergies'])): ?>
                            <span class="badge bg-warning fs-6"><?= htmlspecialchars($admission['allergies']) ?></span>
                        <?php else: ?>
                            <p class="text-muted">Aucune allergie connue</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Instructions et notes -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Instructions et Notes</h6>
            </div>
            <div class="card-body">
                <?php if (!empty($admission['special_instructions'])): ?>
                <h6 class="text-warning">Instructions spéciales</h6>
                <p><?= nl2br(htmlspecialchars($admission['special_instructions'])) ?></p>
                <hr>
                <?php endif; ?>

                <?php if ($currentStatus === 'DISCHARGED' && !empty($admission['discharge_instructions'])): ?>
                <h6 class="text-success">Instructions de sortie</h6>
                <p><?= nl2br(htmlspecialchars($admission['discharge_instructions'])) ?></p>
                <hr>
                <?php endif; ?>

                <?php if (!empty($admission['internal_notes'])): ?>
                <h6 class="text-muted">Notes internes</h6>
                <p><?= nl2br(htmlspecialchars($admission['internal_notes'])) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Soins et traitements -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title mb-0">Soins et Traitements</h6>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addTreatment()">
                    <i class="fas fa-plus me-1"></i>Ajouter
                </button>
            </div>
            <div class="card-body">
                <?php if (!empty($admission['treatments'])): ?>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Traitement</th>
                                <th>Médecin</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($admission['treatments'] as $treatment): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($treatment['date'])) ?></td>
                                <td><?= htmlspecialchars($treatment['description']) ?></td>
                                <td><?= htmlspecialchars($treatment['doctor']) ?></td>
                                <td><?= htmlspecialchars($treatment['notes'] ?? '') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-4">
                    <i class="fas fa-pills fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Aucun traitement enregistré</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Informations patient -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations Patient</h6>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar-circle me-3">
                        <?php if (!empty($admission['patient_photo'])): ?>
                            <img src="<?= $admission['patient_photo'] ?>" alt="Photo" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">
                        <?php else: ?>
                            <i class="fas fa-user fa-lg"></i>
                        <?php endif; ?>
                    </div>
                    <div>
                        <strong><?= htmlspecialchars($admission['patient_name'] ?? '') ?></strong><br>
                        <small class="text-muted">ID: <?= htmlspecialchars($admission['patient_id'] ?? '') ?></small>
                    </div>
                </div>
                
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <small class="text-muted">Âge</small><br>
                        <strong><?= $admission['patient_age'] ?? 'N/A' ?></strong>
                    </div>
                    <div class="col-4">
                        <small class="text-muted">Sexe</small><br>
                        <strong><?= $admission['patient_gender'] ?? 'N/A' ?></strong>
                    </div>
                    <div class="col-4">
                        <small class="text-muted">Groupe</small><br>
                        <strong><?= $admission['patient_blood_group'] ?? 'N/A' ?></strong>
                    </div>
                </div>
                
                <a href="/patients/view/<?= $admission['patient_id'] ?? '' ?>" class="btn btn-outline-primary w-100">
                    <i class="fas fa-user me-2"></i>
                    Voir le Dossier Complet
                </a>
            </div>
        </div>

        <!-- Contact d'urgence -->
        <?php if (!empty($admission['emergency_contact_name'])): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Contact d'Urgence</h6>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong><?= htmlspecialchars($admission['emergency_contact_name']) ?></strong></p>
                <p class="text-muted mb-0">
                    <i class="fas fa-phone me-2"></i>
                    <?= htmlspecialchars($admission['emergency_contact_phone'] ?? 'N/A') ?>
                </p>
            </div>
        </div>
        <?php endif; ?>

        <!-- Historique -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Historique de l'Admission</h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Patient admis</h6>
                            <p class="timeline-text">Service: <?= htmlspecialchars($admission['department'] ?? 'N/A') ?></p>
                            <small class="text-muted"><?= isset($admission['admission_date']) ? date('d/m/Y H:i', strtotime($admission['admission_date'])) : '' ?></small>
                        </div>
                    </div>
                    
                    <?php if (!empty($admission['transfers'])): ?>
                        <?php foreach ($admission['transfers'] as $transfer): ?>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Transfert</h6>
                                <p class="timeline-text">Vers: <?= htmlspecialchars($transfer['to_department']) ?></p>
                                <small class="text-muted"><?= date('d/m/Y H:i', strtotime($transfer['transfer_date'])) ?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    
                    <?php if ($currentStatus === 'DISCHARGED'): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Patient sorti</h6>
                            <small class="text-muted"><?= isset($admission['discharge_date']) ? date('d/m/Y H:i', strtotime($admission['discharge_date'])) : '' ?></small>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-primary" onclick="printAdmission()">
                        <i class="fas fa-print me-2"></i>
                        Imprimer l'Admission
                    </button>
                    
                    <?php if ($currentStatus === 'ADMITTED'): ?>
                    <a href="/hospitalization/edit/<?= $admission['id'] ?? '' ?>" class="btn btn-outline-warning">
                        <i class="fas fa-edit me-2"></i>
                        Modifier l'Admission
                    </a>
                    <button type="button" class="btn btn-outline-info" onclick="transferPatient()">
                        <i class="fas fa-exchange-alt me-2"></i>
                        Transférer le Patient
                    </button>
                    <button type="button" class="btn btn-outline-success" onclick="dischargePatient()">
                        <i class="fas fa-sign-out-alt me-2"></i>
                        Sortir le Patient
                    </button>
                    <?php endif; ?>
                    
                    <?php if ($currentStatus === 'DISCHARGED'): ?>
                    <button type="button" class="btn btn-outline-secondary" onclick="printDischarge()">
                        <i class="fas fa-file-medical me-2"></i>
                        Imprimer la Sortie
                    </button>
                    <?php endif; ?>
                    
                    <button type="button" class="btn btn-outline-secondary" onclick="viewMedicalRecord()">
                        <i class="fas fa-folder-medical me-2"></i>
                        Dossier Médical
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function printAdmission() {
    window.open(`/hospitalization/print/<?= $admission['id'] ?? '' ?>`, '_blank');
}

function printDischarge() {
    window.open(`/hospitalization/print-discharge/<?= $admission['id'] ?? '' ?>`, '_blank');
}

function transferPatient() {
    // Ouvrir un modal pour le transfert
    window.location.href = `/hospitalization/transfer/<?= $admission['id'] ?? '' ?>`;
}

function dischargePatient() {
    // Ouvrir un modal pour la sortie
    window.location.href = `/hospitalization/discharge/<?= $admission['id'] ?? '' ?>`;
}

function addTreatment() {
    // Ouvrir un modal pour ajouter un traitement
    window.location.href = `/hospitalization/treatments/create?admission_id=<?= $admission['id'] ?? '' ?>`;
}

function viewMedicalRecord() {
    window.location.href = `/patients/medical-record/<?= $admission['patient_id'] ?? '' ?>`;
}
</script>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -35px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: -30px;
    top: 17px;
    width: 2px;
    height: calc(100% + 5px);
    background-color: #dee2e6;
}

.timeline-title {
    font-size: 0.9rem;
    margin-bottom: 0.25rem;
}

.timeline-text {
    font-size: 0.8rem;
    margin-bottom: 0.25rem;
    color: #6c757d;
}

.avatar-circle {
    width: 50px;
    height: 50px;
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

