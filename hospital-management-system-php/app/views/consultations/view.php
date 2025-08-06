<?php
$title = 'Détail Consultation - ' . ($consultation['id'] ?? 'N/A');
$pageTitle = 'Détail Consultation';
$currentModule = 'consultations';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Consultation #<?= htmlspecialchars($consultation['id'] ?? 'N/A') ?></h4>
                <small class="text-muted">Détails de la consultation</small>
            </div>
            <div>
                <a href="/consultations" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour au planning
                </a>
                <button type="button" class="btn btn-primary" onclick="editConsultation(<?= $consultation['id'] ?? 0 ?>)">
                    <i class="fas fa-edit me-2"></i>Modifier
                </button>
                <button type="button" class="btn btn-danger" onclick="deleteConsultation(<?= $consultation['id'] ?? 0 ?>)">
                    <i class="fas fa-trash me-2"></i>Supprimer
                </button>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Informations sur la Consultation
                </h5>
                <span class="badge bg-<?= getStatusColor($consultation['status'] ?? 'SCHEDULED') ?> fs-6">
                    <?= getStatusText($consultation['status'] ?? 'SCHEDULED') ?>
                </span>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted">Patient</h6>
                        <p class="mb-1">
                            <strong>
                                <a href="/patients/view/<?= $patient['id'] ?? 0 ?>">
                                    <?= htmlspecialchars(($patient['first_name'] ?? '') . ' ' . ($patient['last_name'] ?? '')) ?>
                                </a>
                            </strong>
                        </p>
                        <p class="mb-1">ID: <?= htmlspecialchars($patient['unique_id'] ?? $patient['id'] ?? 'N/A') ?></p>
                        <p class="mb-0">Tél: <?= htmlspecialchars($patient['phone'] ?? 'N/A') ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Médecin</h6>
                        <p class="mb-1">
                            <strong>
                                Dr. <?= htmlspecialchars(($doctor['first_name'] ?? '') . ' ' . ($doctor['last_name'] ?? '')) ?>
                            </strong>
                        </p>
                        <p class="mb-0">Spécialité: <?= htmlspecialchars($doctor['specialization'] ?? 'Généraliste') ?></p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted">Date et Heure</h6>
                        <p class="mb-1"><strong>Date:</strong> <?= date('d/m/Y', strtotime($consultation['consultation_date'] ?? 'now')) ?></p>
                        <p class="mb-0"><strong>Heure:</strong> <?= date('H:i', strtotime($consultation['start_time'] ?? 'now')) ?> - <?= date('H:i', strtotime($consultation['end_time'] ?? 'now')) ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Type et Priorité</h6>
                        <p class="mb-1"><strong>Type:</strong> <?= htmlspecialchars($consultation['consultation_type'] ?? 'N/A') ?></p>
                        <p class="mb-0"><strong>Priorité:</strong> <?= htmlspecialchars($consultation['priority'] ?? 'N/A') ?></p>
                    </div>
                </div>

                <h6 class="text-muted">Motif de consultation</h6>
                <p class="mb-4"><?= nl2br(htmlspecialchars($consultation['reason'] ?? 'N/A')) ?></p>

                <?php if (!empty($consultation['symptoms'])): ?>
                    <h6 class="text-muted">Symptômes</h6>
                    <p class="mb-4"><?= nl2br(htmlspecialchars($consultation['symptoms'])) ?></p>
                <?php endif; ?>

                <?php if (!empty($consultation['notes'])): ?>
                    <h6 class="text-muted">Notes</h6>
                    <p class="mb-4"><?= nl2br(htmlspecialchars($consultation['notes'])) ?></p>
                <?php endif; ?>

                <?php if (!empty($consultation['room_id'])): ?>
                    <h6 class="text-muted">Salle de consultation</h6>
                    <p class="mb-0">Salle: <?= htmlspecialchars($room['name'] ?? 'N/A') ?> (<?= htmlspecialchars($room['location'] ?? 'N/A') ?>)</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Actions -->
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0">Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <?php if (($consultation['status'] ?? 'SCHEDULED') === 'SCHEDULED'): ?>
                        <button class="btn btn-success" onclick="markAsInProgress(<?= $consultation['id'] ?? 0 ?>)">
                            <i class="fas fa-play-circle me-2"></i>Marquer En Cours
                        </button>
                    <?php elseif (($consultation['status'] ?? 'SCHEDULED') === 'IN_PROGRESS'): ?>
                        <button class="btn btn-success" onclick="markAsCompleted(<?= $consultation['id'] ?? 0 ?>)">
                            <i class="fas fa-check-circle me-2"></i>Marquer Terminée
                        </button>
                    <?php endif; ?>
                    
                    <button class="btn btn-info" onclick="addPrescription(<?= $consultation['id'] ?? 0 ?>)">
                        <i class="fas fa-prescription-bottle-alt me-2"></i>Ajouter Prescription
                    </button>
                    <button class="btn btn-warning" onclick="addLabRequest(<?= $consultation['id'] ?? 0 ?>)">
                        <i class="fas fa-flask me-2"></i>Demande Labo
                    </button>
                    <button class="btn btn-primary" onclick="addRadiologyRequest(<?= $consultation['id'] ?? 0 ?>)">
                        <i class="fas fa-x-ray me-2"></i>Demande Radiologie
                    </button>
                    <button class="btn btn-danger" onclick="cancelConsultation(<?= $consultation['id'] ?? 0 ?>)">
                        <i class="fas fa-times-circle me-2"></i>Annuler Consultation
                    </button>
                </div>
            </div>
        </div>

        <!-- Historique Patient -->
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-history me-2"></i>
                    Historique Patient
                </h6>
            </div>
            <div class="card-body">
                <?php if (!empty($patientConsultations)): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($patientConsultations as $pc): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted"><?= date('d/m/Y', strtotime($pc['consultation_date'])) ?></small>
                                    <br>
                                    <strong><?= htmlspecialchars($pc['consultation_type'] ?? 'Consultation') ?></strong>
                                </div>
                                <span class="badge bg-<?= getStatusColor($pc['status']) ?>">
                                    <?= getStatusText($pc['status']) ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted">Aucune consultation précédente pour ce patient.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

// Fonctions helper
function getStatusColor($status) {
    switch ($status) {
        case 'COMPLETED': return 'success';
        case 'IN_PROGRESS': return 'primary';
        case 'CONFIRMED': return 'info';
        case 'CANCELLED': return 'danger';
        default: return 'secondary';
    }
}

function getStatusText($status) {
    switch ($status) {
        case 'COMPLETED': return 'Terminée';
        case 'IN_PROGRESS': return 'En cours';
        case 'CONFIRMED': return 'Confirmée';
        case 'CANCELLED': return 'Annulée';
        case 'SCHEDULED': return 'Programmée';
        default: return 'Inconnu';
    }
}

ob_start();
?>
<script>
function editConsultation(consultationId) {
    window.location.href = `/consultations/edit/${consultationId}`;
}

function deleteConsultation(consultationId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette consultation ?')) {
        fetch(`/consultations/delete/${consultationId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                alert('Consultation supprimée avec succès!');
                window.location.href = '/consultations';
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

function updateConsultationStatus(consultationId, status) {
    fetch(`/consultations/update-status/${consultationId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ status: status })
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

function markAsInProgress(consultationId) {
    if (confirm('Marquer cette consultation comme "En cours" ?')) {
        updateConsultationStatus(consultationId, 'IN_PROGRESS');
    }
}

function markAsCompleted(consultationId) {
    if (confirm('Marquer cette consultation comme "Terminée" ?')) {
        updateConsultationStatus(consultationId, 'COMPLETED');
    }
}

function cancelConsultation(consultationId) {
    if (confirm('Annuler cette consultation ?')) {
        updateConsultationStatus(consultationId, 'CANCELLED');
    }
}

function addPrescription(consultationId) {
    window.location.href = `/prescriptions/create?consultation_id=${consultationId}`;
}

function addLabRequest(consultationId) {
    window.location.href = `/lims/requests/create?consultation_id=${consultationId}`;
}

function addRadiologyRequest(consultationId) {
    window.location.href = `/ris/requests/create?consultation_id=${consultationId}`;
}
</script>
<?php
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

