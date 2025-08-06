<?php
$title = 'Détails Examen - RIS';
$pageTitle = 'Détails Examen - RIS';
$currentModule = 'ris';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Examen Radiologique #<?= $exam['id'] ?? 'N/A' ?></h4>
                <small class="text-muted">
                    Patient: <?= htmlspecialchars($exam['patient_name'] ?? '') ?> • 
                    Programmé le <?= isset($exam['scheduled_date']) ? date('d/m/Y à H:i', strtotime($exam['scheduled_date'] . ' ' . $exam['scheduled_time'])) : 'N/A' ?>
                </small>
            </div>
            <div>
                <a href="/ris/edit/<?= $exam['id'] ?? '' ?>" class="btn btn-outline-primary me-2">
                    <i class="fas fa-edit me-2"></i>
                    Modifier
                </a>
                <a href="/ris" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Retour au RIS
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
            'SCHEDULED' => 'secondary',
            'CONFIRMED' => 'info',
            'IN_PROGRESS' => 'warning',
            'COMPLETED' => 'success',
            'CANCELLED' => 'danger'
        ];
        $statusLabels = [
            'SCHEDULED' => 'Programmé',
            'CONFIRMED' => 'Confirmé',
            'IN_PROGRESS' => 'En cours',
            'COMPLETED' => 'Terminé',
            'CANCELLED' => 'Annulé'
        ];
        $currentStatus = $exam['status'] ?? 'SCHEDULED';
        ?>
        
        <div class="alert alert-<?= $statusColors[$currentStatus] ?? 'secondary' ?> d-flex align-items-center">
            <i class="fas fa-info-circle me-2"></i>
            <div class="flex-grow-1">
                <strong>Statut: <?= $statusLabels[$currentStatus] ?? $currentStatus ?></strong>
                <?php if ($currentStatus === 'COMPLETED'): ?>
                    <br><small>Rapport disponible - Validé par <?= htmlspecialchars($exam['radiologist'] ?? 'N/A') ?></small>
                <?php elseif ($currentStatus === 'IN_PROGRESS'): ?>
                    <br><small>Examen en cours dans la salle <?= htmlspecialchars($exam['exam_room'] ?? 'N/A') ?></small>
                <?php elseif ($currentStatus === 'CONFIRMED'): ?>
                    <br><small>Patient confirmé - Prêt pour l'examen</small>
                <?php endif; ?>
            </div>
            <?php if ($currentStatus === 'COMPLETED'): ?>
            <div>
                <button type="button" class="btn btn-outline-light btn-sm me-2" onclick="printReport()">
                    <i class="fas fa-print me-1"></i>Imprimer
                </button>
                <button type="button" class="btn btn-outline-light btn-sm" onclick="sendToPatient()">
                    <i class="fas fa-envelope me-1"></i>Envoyer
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
                <h6 class="card-title mb-0">Informations de l'Examen</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <td class="text-muted" style="width: 40%;">Type d'examen:</td>
                                <td>
                                    <strong>
                                        <?php
                                        $examTypes = [
                                            'RADIOGRAPHY' => 'Radiographie',
                                            'CT_SCAN' => 'Scanner (CT)',
                                            'MRI' => 'IRM',
                                            'ULTRASOUND' => 'Échographie',
                                            'MAMMOGRAPHY' => 'Mammographie',
                                            'FLUOROSCOPY' => 'Fluoroscopie',
                                            'ANGIOGRAPHY' => 'Angiographie',
                                            'NUCLEAR_MEDICINE' => 'Médecine nucléaire'
                                        ];
                                        echo $examTypes[$exam['exam_type'] ?? ''] ?? ($exam['exam_type'] ?? 'N/A');
                                        ?>
                                    </strong>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Région anatomique:</td>
                                <td>
                                    <?php
                                    $bodyParts = [
                                        'HEAD' => 'Tête',
                                        'NECK' => 'Cou',
                                        'CHEST' => 'Thorax',
                                        'ABDOMEN' => 'Abdomen',
                                        'PELVIS' => 'Bassin',
                                        'SPINE' => 'Colonne vertébrale',
                                        'UPPER_LIMB' => 'Membre supérieur',
                                        'LOWER_LIMB' => 'Membre inférieur',
                                        'WHOLE_BODY' => 'Corps entier'
                                    ];
                                    echo $bodyParts[$exam['body_part'] ?? ''] ?? ($exam['body_part'] ?? 'N/A');
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Médecin prescripteur:</td>
                                <td><strong><?= htmlspecialchars($exam['referring_doctor'] ?? 'N/A') ?></strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Priorité:</td>
                                <td>
                                    <?php
                                    $priorities = [
                                        'ROUTINE' => '<span class="badge bg-secondary">Routine</span>',
                                        'URGENT' => '<span class="badge bg-warning">Urgent</span>',
                                        'EMERGENCY' => '<span class="badge bg-danger">Urgence</span>',
                                        'STAT' => '<span class="badge bg-danger">STAT</span>'
                                    ];
                                    echo $priorities[$exam['priority'] ?? 'ROUTINE'] ?? '<span class="badge bg-secondary">Routine</span>';
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <td class="text-muted" style="width: 40%;">Date programmée:</td>
                                <td><?= isset($exam['scheduled_date']) ? date('d/m/Y', strtotime($exam['scheduled_date'])) : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Heure programmée:</td>
                                <td><?= isset($exam['scheduled_time']) ? date('H:i', strtotime($exam['scheduled_time'])) : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Salle d'examen:</td>
                                <td>
                                    <?php
                                    $rooms = [
                                        'RADIO_1' => 'Radiologie 1',
                                        'RADIO_2' => 'Radiologie 2',
                                        'CT_1' => 'Scanner 1',
                                        'CT_2' => 'Scanner 2',
                                        'MRI_1' => 'IRM 1',
                                        'ECHO_1' => 'Échographie 1',
                                        'ECHO_2' => 'Échographie 2',
                                        'MAMMO_1' => 'Mammographie 1'
                                    ];
                                    echo $rooms[$exam['exam_room'] ?? ''] ?? ($exam['exam_room'] ?? 'Non assignée');
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Coût:</td>
                                <td><strong><?= number_format($exam['cost'] ?? 0, 0, ',', ' ') ?> FCFA</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Indicateurs spéciaux -->
                <div class="row mt-3">
                    <div class="col-12">
                        <?php if (!empty($exam['contrast_required'])): ?>
                        <span class="badge bg-warning me-2">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            Produit de contraste requis
                        </span>
                        <?php endif; ?>
                        
                        <?php if (!empty($exam['preparation_required'])): ?>
                        <span class="badge bg-info me-2">
                            <i class="fas fa-info-circle me-1"></i>
                            Préparation spéciale requise
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Indication clinique -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Indication Clinique</h6>
            </div>
            <div class="card-body">
                <p><?= nl2br(htmlspecialchars($exam['clinical_indication'] ?? 'Aucune indication fournie')) ?></p>
                
                <?php if (!empty($exam['special_instructions'])): ?>
                <hr>
                <h6 class="text-muted">Instructions Spéciales</h6>
                <p><?= nl2br(htmlspecialchars($exam['special_instructions'])) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Rapport radiologique -->
        <?php if ($currentStatus === 'COMPLETED' && !empty($exam['report'])): ?>
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title mb-0">Rapport Radiologique</h6>
                <div>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="printReport()">
                        <i class="fas fa-print me-1"></i>Imprimer
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success" onclick="sendToPatient()">
                        <i class="fas fa-envelope me-1"></i>Envoyer
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="bg-light p-3 rounded">
                    <?= nl2br(htmlspecialchars($exam['report'])) ?>
                </div>
                
                <?php if (!empty($exam['radiologist']) || !empty($exam['validated_date'])): ?>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted">Radiologue:</small><br>
                        <strong><?= htmlspecialchars($exam['radiologist'] ?? 'N/A') ?></strong>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Date de validation:</small><br>
                        <strong><?= isset($exam['validated_date']) ? date('d/m/Y à H:i', strtotime($exam['validated_date'])) : 'N/A' ?></strong>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php elseif ($currentStatus !== 'COMPLETED'): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Rapport Radiologique</h6>
            </div>
            <div class="card-body text-center">
                <i class="fas fa-x-ray fa-3x text-muted mb-3"></i>
                <p class="text-muted">Le rapport n'est pas encore disponible</p>
                <small class="text-muted">Statut actuel: <?= $statusLabels[$currentStatus] ?? $currentStatus ?></small>
            </div>
        </div>
        <?php endif; ?>

        <!-- Images/Documents -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Images et Documents</h6>
            </div>
            <div class="card-body">
                <?php if ($currentStatus === 'COMPLETED'): ?>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="fas fa-file-image fa-2x text-primary mb-2"></i>
                                <h6>Images DICOM</h6>
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye me-1"></i>Visualiser
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="fas fa-file-pdf fa-2x text-danger mb-2"></i>
                                <h6>Rapport PDF</h6>
                                <button class="btn btn-sm btn-outline-danger" onclick="printReport()">
                                    <i class="fas fa-download me-1"></i>Télécharger
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="fas fa-compact-disc fa-2x text-info mb-2"></i>
                                <h6>CD/DVD</h6>
                                <button class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-burn me-1"></i>Graver
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="text-center py-4">
                    <i class="fas fa-images fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Les images seront disponibles après l'examen</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Notes techniques -->
        <?php if (!empty($exam['technical_notes'])): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Notes Techniques</h6>
            </div>
            <div class="card-body">
                <p><?= nl2br(htmlspecialchars($exam['technical_notes'])) ?></p>
            </div>
        </div>
        <?php endif; ?>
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
                        <?php if (!empty($exam['patient_photo'])): ?>
                            <img src="<?= $exam['patient_photo'] ?>" alt="Photo" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">
                        <?php else: ?>
                            <i class="fas fa-user fa-lg"></i>
                        <?php endif; ?>
                    </div>
                    <div>
                        <strong><?= htmlspecialchars($exam['patient_name'] ?? '') ?></strong><br>
                        <small class="text-muted">ID: <?= htmlspecialchars($exam['patient_id'] ?? '') ?></small>
                    </div>
                </div>
                
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <small class="text-muted">Âge</small><br>
                        <strong><?= $exam['patient_age'] ?? 'N/A' ?></strong>
                    </div>
                    <div class="col-4">
                        <small class="text-muted">Sexe</small><br>
                        <strong><?= $exam['patient_gender'] ?? 'N/A' ?></strong>
                    </div>
                    <div class="col-4">
                        <small class="text-muted">Poids</small><br>
                        <strong><?= $exam['patient_weight'] ?? 'N/A' ?> kg</strong>
                    </div>
                </div>
                
                <a href="/patients/view/<?= $exam['patient_id'] ?? '' ?>" class="btn btn-outline-primary w-100">
                    <i class="fas fa-user me-2"></i>
                    Voir le Dossier Complet
                </a>
            </div>
        </div>

        <!-- Historique -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Historique de l'Examen</h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Examen programmé</h6>
                            <p class="timeline-text">Par <?= htmlspecialchars($exam['created_by'] ?? 'Système') ?></p>
                            <small class="text-muted"><?= isset($exam['created_at']) ? date('d/m/Y H:i', strtotime($exam['created_at'])) : '' ?></small>
                        </div>
                    </div>
                    
                    <?php if (in_array($currentStatus, ['CONFIRMED', 'IN_PROGRESS', 'COMPLETED'])): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Examen confirmé</h6>
                            <small class="text-muted"><?= isset($exam['confirmed_at']) ? date('d/m/Y H:i', strtotime($exam['confirmed_at'])) : 'Date non disponible' ?></small>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (in_array($currentStatus, ['IN_PROGRESS', 'COMPLETED'])): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-warning"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Examen démarré</h6>
                            <small class="text-muted"><?= isset($exam['started_at']) ? date('d/m/Y H:i', strtotime($exam['started_at'])) : 'Date non disponible' ?></small>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($currentStatus === 'COMPLETED'): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Examen terminé</h6>
                            <p class="timeline-text">Validé par <?= htmlspecialchars($exam['radiologist'] ?? 'N/A') ?></p>
                            <small class="text-muted"><?= isset($exam['validated_date']) ? date('d/m/Y H:i', strtotime($exam['validated_date'])) : '' ?></small>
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
                    <button type="button" class="btn btn-outline-primary" onclick="printExam()">
                        <i class="fas fa-print me-2"></i>
                        Imprimer la Demande
                    </button>
                    
                    <?php if ($currentStatus === 'COMPLETED'): ?>
                    <button type="button" class="btn btn-outline-success" onclick="printReport()">
                        <i class="fas fa-file-medical me-2"></i>
                        Imprimer le Rapport
                    </button>
                    <button type="button" class="btn btn-outline-info" onclick="sendToPatient()">
                        <i class="fas fa-envelope me-2"></i>
                        Envoyer au Patient
                    </button>
                    <button type="button" class="btn btn-outline-secondary" onclick="viewImages()">
                        <i class="fas fa-images me-2"></i>
                        Visualiser les Images
                    </button>
                    <?php endif; ?>
                    
                    <?php if (in_array($currentStatus, ['SCHEDULED', 'CONFIRMED'])): ?>
                    <a href="/ris/edit/<?= $exam['id'] ?? '' ?>" class="btn btn-outline-warning">
                        <i class="fas fa-edit me-2"></i>
                        Modifier l'Examen
                    </a>
                    <button type="button" class="btn btn-outline-danger" onclick="cancelExam()">
                        <i class="fas fa-times me-2"></i>
                        Annuler l'Examen
                    </button>
                    <?php endif; ?>
                    
                    <button type="button" class="btn btn-outline-secondary" onclick="duplicateExam()">
                        <i class="fas fa-copy me-2"></i>
                        Dupliquer l'Examen
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function printExam() {
    window.open(`/ris/print/<?= $exam['id'] ?? '' ?>`, '_blank');
}

function printReport() {
    window.open(`/ris/print-report/<?= $exam['id'] ?? '' ?>`, '_blank');
}

function sendToPatient() {
    if (confirm('Envoyer le rapport au patient par email ?')) {
        fetch(`/api/ris/send-report/<?= $exam['id'] ?? '' ?>`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Rapport envoyé avec succès');
            } else {
                alert('Erreur lors de l\'envoi: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de l\'envoi');
        });
    }
}

function viewImages() {
    window.open(`/ris/images/<?= $exam['id'] ?? '' ?>`, '_blank');
}

function cancelExam() {
    if (confirm('Êtes-vous sûr de vouloir annuler cet examen ?')) {
        fetch(`/api/ris/cancel/<?= $exam['id'] ?? '' ?>`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de l\'annulation: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de l\'annulation');
        });
    }
}

function duplicateExam() {
    if (confirm('Créer un nouvel examen basé sur celui-ci ?')) {
        window.location.href = `/ris/create?duplicate=${<?= $exam['id'] ?? '' ?>}`;
    }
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

