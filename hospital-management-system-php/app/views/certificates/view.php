<?php
$title = 'Certificat Médical - Certificats';
$pageTitle = 'Certificat Médical - Certificats';
$currentModule = 'certificates';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Certificat Médical #<?= $certificate['certificate_number'] ?></h4>
                <small class="text-muted">
                    Émis le <?= date('d/m/Y', strtotime($certificate['issue_date'])) ?>
                    pour <?= htmlspecialchars($certificate['patient_name']) ?>
                </small>
            </div>
            <div>
                <div class="btn-group">
                    <a href="/certificates/edit/<?= $certificate['id'] ?>" class="btn btn-outline-primary">
                        <i class="fas fa-edit me-2"></i>
                        Modifier
                    </a>
                    <button type="button" class="btn btn-outline-secondary" onclick="printCertificate()">
                        <i class="fas fa-print me-2"></i>
                        Imprimer
                    </button>
                    <button type="button" class="btn btn-outline-info" onclick="downloadPDF()">
                        <i class="fas fa-download me-2"></i>
                        PDF
                    </button>
                    <a href="/certificates" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>
                        Retour
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Certificat principal -->
        <div class="card" id="certificate-content">
            <div class="card-body p-5">
                <!-- En-tête du certificat -->
                <div class="text-center mb-4">
                    <h3 class="text-primary">CERTIFICAT MÉDICAL</h3>
                    <hr class="w-50 mx-auto">
                </div>

                <!-- Informations du médecin -->
                <div class="mb-4">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Dr. <?= htmlspecialchars($certificate['doctor_name']) ?></strong></p>
                            <?php if (!empty($certificate['doctor_specialty'])): ?>
                                <p><?= htmlspecialchars($certificate['doctor_specialty']) ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6 text-end">
                            <p>Certificat N° <?= htmlspecialchars($certificate['certificate_number']) ?></p>
                            <p><?= date('d/m/Y', strtotime($certificate['issue_date'])) ?></p>
                        </div>
                    </div>
                </div>

                <!-- Contenu du certificat -->
                <div class="mb-4" style="min-height: 300px; line-height: 1.8;">
                    <?php
                    $content = $certificate['content'];
                    // Remplacements automatiques
                    $content = str_replace('[PATIENT_NAME]', $certificate['patient_name'], $content);
                    $content = str_replace('[DOCTOR_NAME]', $certificate['doctor_name'], $content);
                    $content = str_replace('[DATE]', date('d/m/Y', strtotime($certificate['issue_date'])), $content);
                    if (!empty($certificate['duration_days'])) {
                        $content = str_replace('[DURATION]', $certificate['duration_days'], $content);
                    }
                    ?>
                    <div style="white-space: pre-line; text-align: justify;">
                        <?= nl2br(htmlspecialchars($content)) ?>
                    </div>
                </div>

                <!-- Diagnostic -->
                <?php if (!empty($certificate['diagnosis'])): ?>
                <div class="mb-4">
                    <h6>Diagnostic :</h6>
                    <p class="border-start border-primary ps-3">
                        <?= nl2br(htmlspecialchars($certificate['diagnosis'])) ?>
                    </p>
                </div>
                <?php endif; ?>

                <!-- Recommandations -->
                <?php if (!empty($certificate['recommendations'])): ?>
                <div class="mb-4">
                    <h6>Recommandations :</h6>
                    <p class="border-start border-info ps-3">
                        <?= nl2br(htmlspecialchars($certificate['recommendations'])) ?>
                    </p>
                </div>
                <?php endif; ?>

                <!-- Signature -->
                <div class="text-end mt-5">
                    <div class="d-inline-block">
                        <p class="mb-1">Fait à [Ville], le <?= date('d/m/Y', strtotime($certificate['issue_date'])) ?></p>
                        <p class="mb-4">Signature et cachet du médecin</p>
                        <div class="border-top pt-2" style="width: 200px;">
                            <p class="mb-0"><strong>Dr. <?= htmlspecialchars($certificate['doctor_name']) ?></strong></p>
                            <?php if (!empty($certificate['doctor_specialty'])): ?>
                                <small><?= htmlspecialchars($certificate['doctor_specialty']) ?></small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Informations du certificat -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations du Certificat</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr>
                        <td><strong>Type :</strong></td>
                        <td>
                            <?php
                            $typeLabels = [
                                'MEDICAL_LEAVE' => 'Arrêt de travail',
                                'FITNESS' => 'Aptitude physique',
                                'VACCINATION' => 'Vaccination',
                                'BIRTH' => 'Naissance',
                                'DEATH' => 'Décès',
                                'DISABILITY' => 'Handicap',
                                'SPORT' => 'Sport',
                                'TRAVEL' => 'Voyage',
                                'OTHER' => 'Autre'
                            ];
                            ?>
                            <span class="badge bg-primary">
                                <?= $typeLabels[$certificate['certificate_type']] ?? $certificate['certificate_type'] ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Statut :</strong></td>
                        <td>
                            <?php
                            $statusColors = [
                                'DRAFT' => 'warning',
                                'ISSUED' => 'success',
                                'CANCELLED' => 'danger'
                            ];
                            $statusLabels = [
                                'DRAFT' => 'Brouillon',
                                'ISSUED' => 'Émis',
                                'CANCELLED' => 'Annulé'
                            ];
                            ?>
                            <span class="badge bg-<?= $statusColors[$certificate['status']] ?? 'secondary' ?>">
                                <?= $statusLabels[$certificate['status']] ?? $certificate['status'] ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Date d'émission :</strong></td>
                        <td><?= date('d/m/Y', strtotime($certificate['issue_date'])) ?></td>
                    </tr>
                    <?php if (!empty($certificate['expiry_date'])): ?>
                    <tr>
                        <td><strong>Date d'expiration :</strong></td>
                        <td><?= date('d/m/Y', strtotime($certificate['expiry_date'])) ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if (!empty($certificate['duration_days'])): ?>
                    <tr>
                        <td><strong>Durée :</strong></td>
                        <td><?= $certificate['duration_days'] ?> jour(s)</td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td><strong>Créé le :</strong></td>
                        <td><?= date('d/m/Y à H:i', strtotime($certificate['created_at'])) ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Informations du patient -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations du Patient</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <?php if (!empty($patient['photoPath'])): ?>
                        <img src="<?= $patient['photoPath'] ?>" alt="Photo patient" 
                             class="rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-user fa-2x text-muted"></i>
                        </div>
                    <?php endif; ?>
                </div>
                
                <table class="table table-borderless table-sm">
                    <tr>
                        <td><strong>Nom complet :</strong></td>
                        <td><?= htmlspecialchars($patient['firstName'] . ' ' . $patient['lastName']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>ID Patient :</strong></td>
                        <td><?= $patient['uniqueId'] ?></td>
                    </tr>
                    <tr>
                        <td><strong>Date de naissance :</strong></td>
                        <td><?= date('d/m/Y', strtotime($patient['dateOfBirth'])) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Âge :</strong></td>
                        <td><?= $patient['age'] ?? 'N/A' ?> ans</td>
                    </tr>
                    <tr>
                        <td><strong>Sexe :</strong></td>
                        <td><?= $patient['gender'] === 'M' ? 'Masculin' : 'Féminin' ?></td>
                    </tr>
                    <tr>
                        <td><strong>Téléphone :</strong></td>
                        <td><?= htmlspecialchars($patient['phone'] ?? 'N/A') ?></td>
                    </tr>
                </table>
                
                <div class="text-center mt-3">
                    <a href="/patients/view/<?= $patient['id'] ?>" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-eye me-1"></i>
                        Voir le dossier patient
                    </a>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <?php if ($certificate['status'] === 'DRAFT'): ?>
                        <button type="button" class="btn btn-success" onclick="issueCertificate()">
                            <i class="fas fa-certificate me-2"></i>
                            Émettre le Certificat
                        </button>
                    <?php endif; ?>
                    
                    <?php if ($certificate['status'] !== 'CANCELLED'): ?>
                        <button type="button" class="btn btn-outline-warning" onclick="duplicateCertificate()">
                            <i class="fas fa-copy me-2"></i>
                            Dupliquer
                        </button>
                        <button type="button" class="btn btn-outline-danger" onclick="cancelCertificate()">
                            <i class="fas fa-ban me-2"></i>
                            Annuler
                        </button>
                    <?php endif; ?>
                    
                    <button type="button" class="btn btn-outline-info" onclick="sendByEmail()">
                        <i class="fas fa-envelope me-2"></i>
                        Envoyer par Email
                    </button>
                </div>
            </div>
        </div>

        <!-- Historique -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Historique</h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Certificat créé</h6>
                            <p class="timeline-text">
                                <?= date('d/m/Y à H:i', strtotime($certificate['created_at'])) ?>
                            </p>
                        </div>
                    </div>
                    
                    <?php if ($certificate['status'] === 'ISSUED'): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Certificat émis</h6>
                            <p class="timeline-text">
                                <?= date('d/m/Y à H:i', strtotime($certificate['issue_date'])) ?>
                            </p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($certificate['updated_at'] !== $certificate['created_at']): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-warning"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Dernière modification</h6>
                            <p class="timeline-text">
                                <?= date('d/m/Y à H:i', strtotime($certificate['updated_at'])) ?>
                            </p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function printCertificate() {
    const printContent = document.getElementById('certificate-content').innerHTML;
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
            <head>
                <title>Certificat Médical #<?= $certificate['certificate_number'] ?></title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 20px; }
                    .text-center { text-align: center; }
                    .text-end { text-align: right; }
                    .text-primary { color: #0d6efd; }
                    .border-start { border-left: 3px solid #0d6efd; }
                    .border-top { border-top: 1px solid #000; }
                    .ps-3 { padding-left: 1rem; }
                    .pt-2 { padding-top: 0.5rem; }
                    .mb-1 { margin-bottom: 0.25rem; }
                    .mb-4 { margin-bottom: 1.5rem; }
                    .mt-5 { margin-top: 3rem; }
                    hr { margin: 1rem auto; }
                    .w-50 { width: 50%; }
                    .mx-auto { margin-left: auto; margin-right: auto; }
                </style>
            </head>
            <body>
                ${printContent}
            </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}

function downloadPDF() {
    window.open('/certificates/pdf/<?= $certificate['id'] ?>', '_blank');
}

function issueCertificate() {
    if (confirm('Êtes-vous sûr de vouloir émettre ce certificat ?')) {
        fetch('/api/certificates/issue/<?= $certificate['id'] ?>', {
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
                alert('Erreur lors de l\'émission du certificat');
            }
        });
    }
}

function cancelCertificate() {
    if (confirm('Êtes-vous sûr de vouloir annuler ce certificat ?')) {
        fetch('/api/certificates/cancel/<?= $certificate['id'] ?>', {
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
                alert('Erreur lors de l\'annulation du certificat');
            }
        });
    }
}

function duplicateCertificate() {
    window.location.href = '/certificates/create?duplicate=<?= $certificate['id'] ?>';
}

function sendByEmail() {
    if (confirm('Envoyer le certificat par email au patient ?')) {
        fetch('/api/certificates/send-email/<?= $certificate['id'] ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Certificat envoyé avec succès');
            } else {
                alert('Erreur lors de l\'envoi du certificat');
            }
        });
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
    width: 10px;
    height: 10px;
    border-radius: 50%;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: -31px;
    top: 15px;
    width: 2px;
    height: calc(100% + 5px);
    background-color: #dee2e6;
}

.timeline-title {
    font-size: 0.9rem;
    margin-bottom: 5px;
}

.timeline-text {
    font-size: 0.8rem;
    color: #6c757d;
    margin-bottom: 0;
}

@media print {
    .btn, .card-header, .navbar, .sidebar, .col-md-4 {
        display: none !important;
    }
    
    .col-md-8 {
        width: 100% !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>

